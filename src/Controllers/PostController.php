<?php

namespace App\Controllers;

use App\Models\Post;
use App\Response;
use App\Validator;

class PostController
{
    private Post $post;

    public function __construct()
    {
        $this->post = new Post();
    }


    public function index(): void
    {
        $posts = $this->post->all();
        Response::json(200, true, $posts, 'Posts retrieved successfully');
    }

    public function show(string $id): void
    {
        $post = $this->post->find((int) $id);

        if (!$post) {
            Response::json(404, false, null, 'Post not found');
            return;
        }

        Response::json(200, true, $post, 'Post retrieved successfully');
    }

    public function store(): void
    {
        $data = $this->getRequestBody();
        $validator = new Validator();

        if (!$validator->validate($data, [
            'title'   => 'required|min:5|max:255',
            'content' => 'required',
        ])) {
            Response::json(422, false, null, 'Validation Failed', $validator->getErrors());
            return;
        }

        $user = $GLOBALS['auth_user'];
        $post = $this->post->create($data['title'], $data['content'], $user['id']);

        Response::json(201, true, $post, 'Post created successfully');
    }

    public function update(string $id): void
    {
        $existing = $this->post->find((int) $id);

        if (!$existing) {
            Response::json(404, false, null, 'Post not found');
            return;
        }

        $user = $GLOBALS['auth_user'];
        if ((int) $existing['user_id'] !== (int) $user['id']) {
            Response::json(403, false, null, 'Forbidden: You can only update your own posts');
            return;
        }

        $data = $this->getRequestBody();
        $validator = new Validator();

        if (!$validator->validate($data, [
            'title'   => 'required|min:5|max:255',
            'content' => 'required',
        ])) {
            Response::json(422, false, null, 'Validation Failed', $validator->getErrors());
            return;
        }

        $post = $this->post->update((int) $id, $data['title'], $data['content']);

        Response::json(200, true, $post, 'Post updated successfully');
    }

    public function destroy(string $id): void
    {
        $existing = $this->post->find((int) $id);

        if (!$existing) {
            Response::json(404, false, null, 'Post not found');
            return;
        }

        $user = $GLOBALS['auth_user'];
        if ((int) $existing['user_id'] !== (int) $user['id']) {
            Response::json(403, false, null, 'Forbidden: You can only delete your own posts');
            return;
        }

        $this->post->delete((int) $id);

        Response::json(200, true, null, 'Post deleted successfully');
    }

    private function getRequestBody(): array
    {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
}
