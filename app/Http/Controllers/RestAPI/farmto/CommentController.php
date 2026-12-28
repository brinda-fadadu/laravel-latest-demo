<?php

namespace App\Http\Controllers\RestAPI\farmto;


use App\Http\Controllers\Controller;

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

class CommentController extends Controller
{
    ///api/farmto/posts/1/comments?per_page=1&page=1
    public function getComments(Request $request, $postId)
    {
        $perPage = $request->get('per_page', 10);
        $page = $request->get('page', 1);

        $comments = Comment::where('parent_id', 0)
            ->where('id_of_type', $postId)
            ->with('replies.user', 'user') 
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedComments = $comments->map(fn($comment) => $this->formatComment($comment));

        return response()->json(['comments' => $formattedComments]);
    }

    private function formatComment($comment)
    {
        return [
            'id' => $comment->id,
            'user_name' => $comment->user->name,
            'user_image' => asset('images/userimage.jpg'),
            'description' => $comment->description,
            'time' => $comment->created_at->diffForHumans(),
            'post_id' => $comment->id_of_type,
            'replies' => $comment->replies->map(fn($reply) => $this->formatReply($reply)),
        ];
    }
    private function formatReply($reply)
    {
        return [
            'id' => $reply->id,
            'user_name' => $reply->user->name,
            'user_image' => asset('images/userimage.jpg'),
            'description' => $reply->description,
            'time' => $reply->created_at->diffForHumans(),
        ];
    }


    public function save(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer',
            'description' => 'required|string|max:255',
        ]);

        $auth = auth('seller')->check() ? auth('seller') : auth();
        $user = $auth->user();
        $user_type = auth('seller')->check() ? 'seller' : 'user';
        $user_name = $user_type === 'seller' 
            ? $user->f_name . ' ' . $user->l_name 
            : $user->name;

        $comment = Comment::create([
            'user_id' => $user->id,
            'user_type' => $user_type,
            'id_of_type' => $request->post_id,
            'description' => $request->description,
            'parent_id' => $request->parent_id ?? 0,
            'comment_id' => $request->comment_id,
            'type' => $request->type,
            'is_type' => 'post',
        ]);

        $user_image = $user_type === 'user'
            ? ($user->image 
                ? asset('storage/profile/' . $user->image) 
                : asset('images/userimage.jpg'))
            : ($user->image 
                ? asset('storage/seller/' . $user->image) 
                : asset('images/userimage.jpg'));

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'user_id' => "{$user_type}_{$comment->user_id}",
                'user_name' => $user_name,
                'user_image' => $user_image,
                'description' => $comment->description,
                'time' => 'Just now',
                'post_id' => $request->post_id,
                'parent_id' =>  $request->parent_id ?? 0,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'comment_id' => 'required|integer',
            'description' => 'required|string|max:255',
        ]);

        $auth = auth('seller')->check() ? auth('seller') : auth();
        $user = $auth->user();

        $comment = Comment::find($validatedData['comment_id']);

        if (!$comment) {
            return response()->json(['success' => false, 'message' => 'Comment not found'], 404);
        }

        if ($comment->user_id != $user->id) {
            return response()->json(['success' => false, 'message' => 'You are not authorized to update this comment'], 403);
        }

        $comment->update(['description' => $validatedData['description']]);

        return response()->json(['success' => true, 'message' => 'Comment updated successfully']);
    }

    public function delete(Request $request)
    {
        $validatedData = $request->validate([
            'comment_id' => 'required',
        ]);

        $auth = auth('seller')->check() ? auth('seller') : auth();
        $user = $auth->user();

        $comment = Comment::find($request->comment_id);

        if (!$comment) {
            return response()->json(['success' => false, 'message' => 'Comment not found'], 404);
        }

        if ($comment->user_id != $user->id) {
            return response()->json(['success' => false, 'message' => 'You are not authorized to delete this comment'], 403);
        }

        if ($comment->parent_id == 0) {
            Comment::where('parent_id', $comment->id)
                ->where('user_id', $user->id)
                ->delete();
        }

        $comment->delete();

        $message = $comment->parent_id == 0 
            ? 'Comment and its replies deleted successfully' 
            : 'Comment deleted successfully';

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function react(Request $request)
    {
        $validatedData = $request->validate([
            'react' => 'required|string',
            'request_type' => 'required|in:update,toggle',
            'comment_id' => 'required|integer|exists:comments,id',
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

        $comment = Comment::findOrFail($validatedData['comment_id']);

        if (!$comment) {
            return response()->json(['error' => 'Comment not found'], 404);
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

        return response()->json([
            'success' => true,
            'user_comment_reacts' => $reactions,
            'my_react' => $all_reacts[$user_key] ?? null,
            'comment_id' => $validatedData['comment_id'],
        ]);
    }



}
