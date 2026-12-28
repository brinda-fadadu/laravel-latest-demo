<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Models\MediaFiles;
use Illuminate\Support\Facades\Storage;
use Str;
use Brian2694\Toastr\Facades\Toastr;
class CommentController extends Controller
{
    public function fetchComments($postId)
    {
        $comments = Comment::where('parent_id', 0) // Fetch only top-level comments
            ->where('id_of_type', $postId)
            ->with('replies.user') // Load replies and user data
            ->latest()
            ->get();
        $formattedComments = $comments->map(function ($comment) {
            return [
                'id' => $comment->id,
                'user_name' => $comment->user->name,
                'user_image' => asset('images/userimage.jpg'),
                'description' => $comment->description,
                'time' => $comment->created_at->diffForHumans(),
                'post_id' => $comment->id_of_type,
                'replies' => $comment->replies->map(function ($reply) {
                    return [
                        'id' => $reply->id,
                        'user_name' => $reply->user->name,
                        'user_image' => asset('images/userimage.jpg'),
                        'description' => $reply->description,
                        'time' => $reply->created_at->diffForHumans(),
                        'post_id' => $reply->id_of_type,
                        'parent_id' => $reply->parent_id
                    ];
                })
            ];
        });
        return response()->json(['comments' => $formattedComments]);
    }
    public function storeComment(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer',
            'description' => 'required|string|max:255',
        ]);

        if (auth('customer')->check()) {
            $user = auth('customer')->user();
            $user_type = 'user';
            $user_name = $user->name;
        } elseif (auth('seller')->check()) {
            $user = auth('seller')->user();
            $user_type = 'seller';
            $user_name = $user->f_name . ' ' . $user->l_name;
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $comment = Comment::create([
            'user_id' => $user->id,
            'user_type' => $user_type,
            'id_of_type' => $request->post_id,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
            'comment_id' => $request->comment_id,
            'type' => $request->type,
            'is_type' => 'post'
        ]);

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'user_id' => $user_type . '_' . $comment->user_id,
                'user_name' => $user_name,
                'user_image' => $comment->user_type == 'user'
                    ? ($comment->user->image
                        ? asset('storage/profile/' . $comment->user->image)
                        : asset('images/userimage.jpg'))
                    : ($user->image
                        ? asset('storage/seller/' . $user->image)
                        : asset('images/userimage.jpg')),

                'description' => $comment->description,
                'time' => 'Just now',
                'post_id' => $request->post_id,
                'parent_id' => $request->parent_id
            ]
        ]);
    }

    // public function handleReaction(Request $request)
    // {
    //     $form_data = $request->all();

    //     if(auth('customer')->check()){
    //         $user = User::find(auth('customer')->id());
    //     }else{
    //         $user = Seller::find(auth('seller')->id());
    //     }

    //     if ($form_data['type'] == 'post') {
    //         $post_data = Post::where('id', $form_data['post_id'])->first();
    //         $all_reacts = json_decode($post_data['user_reacts'], true) ?? [];
    //         if ($form_data['request_type'] == 'update') {
    //             $all_reacts[$user->id] = $form_data['react'];
    //         }
    //         if ($form_data['request_type'] == 'toggle') {
    //             if (array_key_exists($user->id, $all_reacts)) {
    //                 unset($all_reacts[$user->id]);
    //             } else {
    //                 $all_reacts[$user->id] = 'like';
    //             }
    //         }
    //         $all_reacts[$user->id] = 'like';
    //         $data['user_reacts'] = json_encode($all_reacts);
    //         Post::where('id', $form_data['post_id'])->update($data);
    //         $page_data['user_reacts'] = $all_reacts;
    //         $page_data['user_info'] = $user;
    //         $page_data['ajax_call'] = true;
    //         $page_data['my_react'] = true;
    //         $page_data['post_react'] = true;
    //         if ($form_data['response_type'] == 'number') {
    //             return count($all_reacts);
    //         } else {
    //             return view('partials.post_reacts', $page_data);
    //         }
    //     }
    // }

    public function handleReaction(Request $request)
    {
        $form_data = $request->all();

        if (auth('customer')->check()) {
            $user = User::find(auth('customer')->id());
            $user_type = 'user';
        } elseif (auth('seller')->check()) {
            $user = Seller::find(auth('seller')->id());
            $user_type = 'seller';
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($form_data['type'] == 'post') {
            $post_data = Post::where('id', $form_data['post_id'])->first();

            $all_reacts = json_decode($post_data['user_reacts'], true) ?? [];

            $user_key = $user_type . '_' . $user->id;

            if ($form_data['request_type'] == 'update') {
                $all_reacts[$user_key] = $form_data['react'];
            }
            if ($form_data['request_type'] == 'toggle') {
                if (array_key_exists($user_key, $all_reacts)) {
                    unset($all_reacts[$user_key]);
                } else {
                    $all_reacts[$user_key] = 'like';
                }
            }

            $data['user_reacts'] = json_encode($all_reacts);
            Post::where('id', $form_data['post_id'])->update($data);

            $page_data['user_reacts'] = $all_reacts;
            $page_data['user_info'] = $user;
            $page_data['ajax_call'] = true;
            $page_data['my_react'] = true;
            $page_data['post_react'] = true;

            if ($form_data['response_type'] == 'number') {
                return count($all_reacts);
            } else {
                return view('partials.post_reacts', $page_data);
            }
        }
    }


    public function handleCommentReaction(Request $request)
    {
        $request->validate([
            'react' => 'required|string',
            'request_type' => 'required|in:update,toggle',
            'comment_id' => 'required|integer|exists:comments,id',
        ]);
        $comment = Comment::findOrFail($request->comment_id);
        if (auth('customer')->check()) {
            $user = auth('customer')->id();
            $user_type = 'user';
        } elseif (auth('seller')->check()) {
            $user = auth('seller')->id();
            $user_type = 'seller';
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $reactions = json_decode($comment->user_reacts, true) ?? [];
        $user_key = $user_type . '_' . $user;
        if ($request->request_type == 'update') {
            $reactions[$user_key] = $request->react;
        } elseif ($request->request_type == 'toggle') {
            if (isset($reactions[$user_key])) {
                unset($reactions[$user_key]);
            } else {
                $reactions[$user_key] = 'like';
            }
        }
        $comment->update(['user_reacts' => json_encode($reactions)]);
        $page_data['user_comment_reacts'] = $reactions;
        $page_data['user_info'] = $user;
        $page_data['ajax_call'] = true;
        $page_data['my_react'] = true;
        $page_data['comment_react'] = true;
        return view('partials.comment_reacts', $page_data);
    }
    public function load_post_comments(Request $request)
    {
        // $post = Post::where('posts.status', 'active')
        //     ->where('posts.id', $request->post_id)
        //     ->join('users', 'posts.user_id', '=', 'users.id')
        //     ->select('posts.*', 'users.name', 'users.image', 'posts.created_at as created_at')->get()->first();
        $comments = DB::table('comments')
            ->leftJoin('users', function ($join) {
                $join->on('comments.user_id', '=', 'users.id')
                    ->where('comments.user_type', '=', 'user');
            })
            ->leftJoin('sellers', function ($join) {
                $join->on('comments.user_id', '=', 'sellers.id')
                    ->where('comments.user_type', '=', 'seller');
            })
            ->where('comments.is_type', $request->type)
            ->where('comments.id_of_type', $request->post_id)
            ->where('comments.parent_id', $request->parent_id)
            ->select(
                'comments.*',
                DB::raw("COALESCE(users.name, CONCAT(sellers.f_name, ' ', sellers.l_name)) as name"),
                DB::raw("COALESCE(users.image, sellers.image) as image")
            )
            ->orderBy('id', 'DESC')->skip($request->total_loaded_comments)->take(3)->get();
        // $page_data['post'] = $post;
        $page_data['type'] = $request->type;
        $page_data['post_id'] = $request->post_id;
        $page_data['preview'] =$request->preview;
        if ($request->parent_id == 0) {
            $page_data['comments'] = $comments;
            return view('partials.comments', $page_data);
        } else {
            $page_data['child_comments'] = $comments;
            return view('partials.child_comments', $page_data);
        }
    }
    public function comment_delete($comment_id)
    {
        Comment::where('id', $comment_id)->delete();
        
        return response()->json([
            'success' => true,
        ]);
    }

    public function save_post($id)
    {
        if (auth('customer')->check()) {
            $user = User::find(auth('customer')->id());
        } else {
            $user = User::find(auth('seller')->id());
        }
        
        if (!$user) {
            Toastr::error('User not found');
            return redirect()->back();
        }
        
        if (!isset($user->save_post)) {
            Toastr::error('Save post feature not available for this user type');
            return redirect()->back();
        }
        
        $savedPosts = $user->save_post ? json_decode($user->save_post, true) : [];
        if (!in_array($id, $savedPosts)) {
            $savedPosts[] = $id;
        }
        $user->save_post = json_encode($savedPosts);
        $user->save();
        Toastr::success('Post Save Successfully');
        return redirect()->back();
    }

    public function unsave_post($id)
    {
        if (auth('customer')->check()) {
            $user = User::find(auth('customer')->id());
        } else {
            $user = User::find(auth('seller')->id());
        }
        
        if (!$user) {
            Toastr::error('User not found');
            return redirect()->back();
        }
        
        if (!isset($user->save_post)) {
            Toastr::error('Save post feature not available for this user type');
            return redirect()->back();
        }
        
        $savedPostsJson = $user->save_post;
        $save_posts = json_decode($savedPostsJson, true);
        if (($key = array_search($id, $save_posts)) !== false) {
            unset($save_posts[$key]);
            $user->save_post = json_encode(array_values($save_posts));
            $user->save();
        }
        Toastr::success('Post Unsave Successfully');
        return redirect()->back();
    }
    public function single_post($id, $type = null)
    {
        $post = Post::where('id', $id)->first();
        
        if (!empty($post)) {
            $page_data['post'] = $post;
            $page_data['user_info'] = User::find(auth('customer')->id()) ?? User::find($post->user_id);
            $page_data['type'] = 'user_post';
            $page_data['image_id'] = $type;
            
            return view(VIEW_FILE_NAMES['web_index'], $page_data);
        } else {
            $page_data['post'] = '';
            $page_data['user_info'] = User::find(auth('customer')->id());
            return view(VIEW_FILE_NAMES['web_index'], $page_data);
        }
    }
    public function edit_post_form($id)
    {
        $page_data['post'] = Post::where('id', $id)->first();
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
        $page_data['friends'] = $users->concat($sellers);
        return view('partials.edit_post_modal', $page_data);
    }
    public function edit_post($id, Request $request)
    {
        $rules = [
            //'privacy' => ['required', Rule::in(['private', 'public'])],
            'description' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['validationError' => $validator->errors()], 422);
        }

        // Find existing post
        $post = Post::findOrFail($id);
        $post->privacy = $request->privacy ?? 'public';

        // Extract hashtags and URLs
        if (!empty($request->description)) {
            preg_match_all('/#(\w+)/', $request->description, $matchesHashtags);
            preg_match_all('/\b(?:https?|ftp):\/\/\S+/', $request->description, $matchesUrls);

            $post->description = nl2br($request->description);

            // Convert URLs to clickable links
            if (!empty($matchesUrls[0])) {
                foreach ($matchesUrls[0] as $url) {
                    $urlLink = '<a href="' . $url . '" class="url-link hashtag-link" target="_blank">' . $url . '</a>';
                    $post->description = str_replace($url, $urlLink, $post->description);
                }
            }

            // Convert hashtags to clickable links
            if (!empty($matchesHashtags[1])) {
                $hashtags = '#' . implode(', #', $matchesHashtags[1]);
                $post->hashtag = $hashtags;

                foreach ($matchesHashtags[1] as $tag) {
                    $tagLink = '<a href="' . route('search', ['search' => $tag]) . '" class="hashtag-link">#' . $tag . '</a>';
                    $post->description = str_replace("#$tag", $tagLink, $post->description);
                }
            } else {
                $post->hashtag = '';
            }
        } else {
            $post->description = '';
            $post->hashtag = '';
        }

        // Handle mobile app image update
        if ($request->hasFile('mobile_app_image')) {
            if ($post->mobile_app_image) {
                Storage::disk('public')->delete($post->mobile_app_image);
            }

            $mobileImage = $request->file('mobile_app_image');
            $path = $mobileImage->store('uploads/posts/images', 'public');
            $post->mobile_app_image = $path;
        }
        if (isset($request->feeling_and_activity_id) && !empty($request->feeling_and_activity_id)) {
            $post->activity_id = $request->feeling_and_activity_id;
        }
        if ($request->has('tagged_users_id') && is_array($request->tagged_users_id)) {
            $tagged_users = array_map(function ($user) {
                return json_decode($user, true);
            }, $request->tagged_users_id);
        } else {
            $tagged_users = [];
        }
        $post->tagged_user_ids = json_encode($tagged_users);
        $post->updated_at = now();
        $post->save();
        if ($request->hasFile('uploaded_files')) {
            foreach ($request->file('uploaded_files') as $file) {
                $file_ext = strtolower($file->getClientOriginalExtension());

                if (in_array($file_ext, ['avi', 'mp4', 'webm', 'mov', 'wmv', 'mkv'])) {
                    $path = $file->store('uploads/posts', 'public');
                    $file_type = 'video';
                } else {
                    $path = $file->store('uploads/posts', 'public');
                    $file_type = 'image';
                }

                MediaFiles::create([
                    'user_id'    => $post->user_id != null ? auth('customer')->user()->id : auth('seller')->user()->id,
                    'post_id'    => $post->id,
                    'file_name'  => str_replace('public/', '', $path),
                    'file_type'  => $file_type,
                    'privacy'    => $request->privacy ?? 'public',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        Toastr::success('Your post has been updated');
        return redirect()->back();
    }
    public function delete_media_file($id)
    {
        $user_id = auth('customer')->check() ? auth('customer')->user()->id : auth('seller')->user()->id;

        $media_file = MediaFiles::where('id', $id)->where('user_id', $user_id);
        if ($media_file->count() > 0) {
            remove_file('public/storage/uploads/posts/' . $media_file->first()->file_name);
            MediaFiles::find($id)->delete();
            $response = array('alertMessage' => 'Image deleted successfully', 'fadeOutElem' => "#previous-uploaded-img-" . $id);
        } else {
            $response = array('alertMessage' => 'Image not found');
        }

        return json_encode($response);
    }
}
