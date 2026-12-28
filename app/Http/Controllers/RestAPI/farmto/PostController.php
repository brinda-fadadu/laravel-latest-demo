<?php

namespace App\Http\Controllers\RestAPI\farmto;

use App\Http\Controllers\Controller;
use App\Http\Requests\Request;
use App\Enums\ViewPaths\Admin\Auth;
use Illuminate\Support\Facades\Storage;
use App\Enums\GlobalConstant;
use App\Http\Requests\Vendor\PostsUpdateApiRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Vendor\PostsAddApiRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Services\PostService;
use Illuminate\Validation\Rule;
use App\Traits\FileManagerTrait;
use App\Models\{Post, PostShare, Seller, Story, Report, User, ShopFollower, Shop, MediaFiles};

class PostController extends Controller
{
    use FileManagerTrait;
    private PostService $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }


    ///api/farmto/posts?filter=all&sort_by=attendance_count&per_page=2&page=2
    public function getPosts(Request $request)
    {
        // Get the filter parameter from the request, default to 'timeline'
        $filter = $request->get('filter', 'timeline'); // Default filter is 'timeline'

        // Fetch stories
        $stories = $this->getStories();

        // Fetch posts based on the filter
        $posts = $this->getFilteredPosts($filter);

        // Handle shared posts
        $this->handleSharedPosts($posts);

        // Fetch friends (users and sellers)
        $friends = $this->getFriends();

        $vendors = Shop::inRandomOrder()->limit(3)->get();
        
        $authUser = auth()->user();

        $followingVendors = [];
    
        if ($authUser) {
            $followingVendors = Shop::whereHas('users', function($query){
                $query->where('user_id', auth()->user()->id);
            })->inRandomOrder()->limit(3)->get();
        }


        // Prepare the response data
        $payload = [
            'auth_user' => $authUser,
            'stories' => $stories,
            'posts' => $posts,
            'friends' => $friends,
            'vendors' => $vendors,
            'followingVendors' => $followingVendors,
        ];

        return response()->json($payload);
    }

    private function getStories()
    {
        $userId = auth()->user() ? auth()->user()->id : null;

        return Story::with(['user'])->where(function ($query) use ($userId) {
                $query->where('stories.privacy', '!=', 'private')
                    ->orWhere('stories.user_id', $userId);
            })
            ->where('stories.status', 'active')
            ->where('stories.created_at', '>=', now()->subDay())
            // ->join('users', 'stories.user_id', '=', 'users.id')
            // ->select('stories.*', 'users.name', 'users.image', 'stories.created_at as created_at')
            ->take(15)
            ->orderBy('stories.id', 'DESC')
            ->get();
    }

    private function getFilteredPosts($filter)
    {
        $perPage = request('per_page', 10); // Default to 10
        $page = request('page', 1); // Default to page 1
    
        $query = Post::query();
            // ->leftJoin('events', 'posts.publisher_id', '=', 'events.id')
            // ->select('posts.*', 'events.id as event_id', 'events.title', 'events.event_date', 'events.event_time', 'events.location', 'events.thumbnail', 'events.banner');
        $query->with(['events']);

        if ($filter == 'popular') {
            $query->withCount('comments')
                ->withCount('shares')
                ->orderBy('posts.id', 'desc');
        } elseif ($filter == 'following') {
            $followingShops = Shop::whereIn('id', ShopFollower::where('user_id', auth('customer')->id())->pluck('shop_id'))
                ->pluck('seller_id');
            $query->whereIn('posts.seller_id', $followingShops);
        } else {
            $query->orderBy('id', 'DESC');
        }
    
        // Paginate the results
        $posts = $query->paginate($perPage, ['*'], 'page', $page);
    
        // Perform additional processing on the paginated results
        $posts->getCollection()->transform(function ($post) {
            $post->likes_count = $post->likesCount();
            $post->engagement_score = $post->comments_count + $post->shares_count + $post->likes_count;
            return $post;
        });
    
        if ($filter == 'popular') {
            $posts->setCollection(
                $posts->getCollection()->filter(function ($post) {
                    return $post->engagement_score > 0;
                })
            );
        }
    
        return $posts;
    }

    private function handleSharedPosts($posts)
    {
        $posts->each(function ($post) {
            if ($post->post_type == 'share' && $post->publisher_id) {
                $originalPost = Post::find($post->publisher_id);
                if ($originalPost) {
                    $post->original_post = $originalPost;
                }
            }
        });
    }

    private function getFriends()
    {
        $users = User::select('id', 'name', 'image')
            ->where('is_active', 1)
            ->get()
            ->map(function ($user) {
                $user->type = 'user';
                return $user;
            });

        $sellers = Seller::select('id', DB::raw("CONCAT(f_name, ' ', l_name) as name"), 'image')
            ->get()
            ->map(function ($seller) {
                $seller->type = 'seller';
                return $seller;
            });

        return $users->concat($sellers);
    }

    public function save(PostsAddApiRequest $request)
    {
        try {

            $validated = $request->validated();

            if ($request->hasFile('mobile_app_image')) {

                $validated['mobile_app_image'] = $this->upload('mobile_images/', 'webp', $request->file('mobile_app_image'));
            }

            $post = Post::create([
                ...$validated,
                'seller_id'       => auth('seller')->id(),
                'user_id'         => auth()->user() ? auth()->user()->id : null,
                'publisher_id'    => $validated['event_id'] ?? null,
                'description'     => $validated['description'],
                'status'          => 'active',
                'privacy'         => 'public',
                'publisher'       => 'post',
                'tagged_user_ids' => $this->getTaggedUsers($validated['tagged_users_id'] ?? null),
                'mobile_app_image' => $validated['mobile_app_image'] ?? null,
                'post_type'       => $request->hasFile('multiple_files') ? 'image' : 'text'
            ]);

            if ($request->hasFile('multiple_files')) {
                $this->storeMediaFiles($post, $request->file('multiple_files'));
            }

            return $post;
        } catch (\Exception $e) {
            Log::error('Error creating post: ' . $e->getMessage());
            throw $e;
        }
    }

    private function getTaggedUsers(array | null $taggedUsersId): string | null
    {
        if (!empty($taggedUsersId) && is_array($taggedUsersId)) {
            return json_encode(array_map(fn($user) => json_decode($user, true), $taggedUsersId));
        }
        return null;
    }

    private function storeMediaFiles(Post $post, array $files)
    {
        collect($files)->each(function ($file) use ($post) {

            $fileType = $file->getClientOriginalExtension();

            $isVideo = in_array($fileType, GlobalConstant::VIDEO_EXTENSION);

            // Not sure why we have different folders here
            $folder = $isVideo ? 'post/videos/' : 'uploads/posts/';

            if($isVideo) {
                $fileName = $this->fileUpload($folder, $fileType, $file);
            }
            else{
                $fileName = $this->upload($folder, $fileType, $file);
            }
      
            $post->mediaFiles()->create([
                'file_name' => $fileName,
                'file_type' => $fileType,
                'user_id' => auth('seller')->id(), //@todo: this might not be needed since post is already created by the seller
            ]);
        });
        
    }

    public function delete(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
        ]);

        $user = null;
        
        if (auth('seller')->check()) {
            $user = Seller::find(auth('seller')->id());
        } else {
            $user = User::find(auth()->user()->id);
        }
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $post = Post::find($request->post_id);

        if ($post->user_id != $user->id && $post->seller_id != $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!$post) {
            return response()->json(['error' => 'Post not found'], 404);
        }

        if ($post->delete()) {
            return response()->json(['success' => true, 'message' => 'Post deleted successfully']);
        } else {
            return response()->json(['error' => 'Failed to delete post'], 500);
        }
    }

    public function react(Request $request)
    {
        $validatedData = $request->validate([
            'post_id' => 'required|integer',
            'type' => 'required|string|in:post',
            'request_type' => 'required|string|in:update,toggle',
            'react' => 'nullable|string',
        ]);

        if (auth('seller')->check()) {
            $user = Seller::find(auth('seller')->id());
            $user_type = 'seller';
        } else {
            $user = User::find(auth()->user()->id);
            $user_type = 'user';
        } 

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $post = Post::find($validatedData['post_id']);

        if (!$post) {
            return response()->json(['error' => 'Post not found'], 404);
        }

        $all_reacts = json_decode($post->user_reacts, true) ?? [];
        $user_key = $user_type . '_' . $user->id;

        if ($validatedData['request_type'] === 'update') {
            $all_reacts[$user_key] = $validatedData['react'];
        } elseif ($validatedData['request_type'] === 'toggle') {
            if (array_key_exists($user_key, $all_reacts)) {
                unset($all_reacts[$user_key]);
            } else {
                $all_reacts[$user_key] = 'like';
            }
        }

        $post->update(['user_reacts' => json_encode($all_reacts)]);

        return response()->json([
            'success' => true,
            'user_reacts' => $all_reacts,
            'my_react' => $all_reacts[$user_key] ?? null,
            'post_id' => $validatedData['post_id'],
        ]);
    }

    public function update(PostsUpdateApiRequest $request)
    {
       
        try {
            $validated = $request->validated();

            $post = Post::find($request->post_id);
            if (!$post) {
                return response()->json(['error' => 'Post not found'], 404);
            }

            if($request->hasFile('mobile_app_image')) {

                $validated['mobile_app_image'] = $this->upload('mobile_images/', 'webp', $request->file('mobile_app_image'));
            }

            if ($request->hasFile('multiple_files')) {
                $this->storeMediaFiles($post, $request->file('multiple_files'));
            }
            
            $post->update([
                ...$validated,
                'post_type' => $post->refresh()->mediaFiles()->exists() ? 'image' : 'text',
                'tagged_user_ids' => $this->getTaggedUsers($validated['tagged_users_id'] ?? null),
            ]);

            return $post;
        } catch (\Exception $e) {
            Log::error('Error updating post: ' . $e->getMessage());
            throw $e; 
        }
    }

    public function report(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
            'report' => 'required|string|max:255',
        ]);

        $post = Post::find($request->post_id);
        
        if (!$post) {
            return response()->json(['error' => 'Post not found'], 404);
        }

        if (auth('seller')->check()) {
            $user = Seller::find(auth('seller')->id());
            $user_type = 'seller';
        } else {
            $user = User::find(auth()->user()->id);
            $user_type = 'user';
        }

        Report::create([
            'post_id' => $request->post_id,
            'user_id' => $user->id,
            'user_type' => $user_type,
            'report' => $request->report,
        ]);

        return response()->json(['success' => true, 'message' => 'Post reported successfully']);
    }

    public function shareOnMyTimeline(Request $request)
    {
        $request->validate([
            'shared_post_id' => 'required|integer|exists:posts,id',
            'postUrl' => 'nullable|string|max:255',
            'productUrl' => 'nullable|string|max:255',
            'is_memory' => 'nullable|boolean',
        ]);

        $authUser = auth('seller')->check() ? auth('seller')->user() : auth()->user();
        $userType = auth('seller')->check() ? 'seller' : 'user';

        $postShare = PostShare::create([
            "{$userType}_id" => $authUser->id,
            'post_id' => $request->shared_post_id,
            'shared_on' => 'group',
        ]);

        $post = new Post([
            "{$userType}_id" => $authUser->id,
            'publisher' => $request->is_memory ? 'memory' : 'post',
            'publisher_id' => $authUser->id,
            'post_type' => 'share',
            'privacy' => 'public',
            'tagged_user_ids' => json_encode([]),
            'description' => $request->shared_post_id ? $request->postUrl : ($request->shared_product_id ? $request->productUrl : null),
            'status' => 'active',
            'user_reacts' => json_encode([]),
            'shared_user' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $post->save();

        return response()->json(['success' => true, 'message' => 'Posted On My Timeline Successfully']);
    }

    ///api/farmto/posts/save-post
    /*
    {
        "post_id": 1
    }
    */
    public function savePost(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
        ]);

        $post_id = $request->post_id;

        $authUser = auth('seller')->check() ? auth('seller')->user() : auth()->user();
        $user = User::find($authUser->id);

        $savedPosts = $user->save_post ? json_decode($user->save_post, true) : [];

        if (!in_array($post_id, $savedPosts)) {
            $savedPosts[] = $post_id;
        }

        $user->save_post = json_encode($savedPosts);
        $user->save();
      
        return response()->json(['success' => true, 'message' => 'Post Saved Successfully']);
    }
  
    ///api/farmto/posts/unsave-post
    /*
    {
        "post_id": 1
    }
    */
    public function unsavePost(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer|exists:posts,id',
        ]);

        $post_id = $request->post_id;
    
        $authUser = auth('seller')->check() ? auth('seller')->user() : auth()->user();
        $user = User::find($authUser->id);

        $savedPostsJson = $user->save_post;

        $save_posts = json_decode($savedPostsJson, true);
        if (($key = array_search($post_id, $save_posts)) !== false) {
            unset($save_posts[$key]);
            $user->save_post = json_encode(array_values($save_posts));
            $user->save();
        }
        
        return response()->json(['success' => true, 'message' => 'Post Unsaved Successfully']);
    }

}
