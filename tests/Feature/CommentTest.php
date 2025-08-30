<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

test('comment successful', function () {
    $user = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);
    $response = $this->actingAs($user)->post(
        "api/post/$post->id/comment/add",
        [
            'content' => 'This is a test comment'
        ]
    );

    $response->assertStatus(200)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['status', 'message', 'data'])
            ->whereAllType([
                'status' => 'string',
                'message' => 'string',
                'data' => 'array'
            ]));
});

test('comment unsuccessful', function () {
    $user = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);
    $response = $this->actingAs($user)->post(
        "api/post/$post->id/comment/add",
        [
            'content' => ''
        ]
    );

    $response->assertStatus(422)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['message', 'errors'])
            ->whereAllType([
                'message' => 'string',
                'errors' => 'array'
            ])
            ->etc()
        );
});

test('edit comment successful', function () {
    $user = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);

    $comment = $post->comments()->create([
        'content' => 'This is a test comment',
        'user_id' => $user->id
    ]);

    $response = $this->actingAs($user)->post(
        "api/post/comment/$comment->id/edit",
        [
            'content' => 'This is an edited test comment'
        ]
    );

    $response->assertStatus(200)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['status', 'message', 'data'])
            ->whereAllType([
                'status' => 'string',
                'message' => 'string',
                'data' => 'array'
            ]));
});

test('edit comment unsuccessful', function () {
    $user = User::factory()->create();
    $user2 = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);

    $comment = $post->comments()->create([
        'content' => 'This is a test comment',
        'user_id' => $user->id
    ]);

    $response = $this->actingAs($user2)->post(
        "api/post/comment/$comment->id/edit",
        [
            'content' => 'This is an edited test comment'
        ]
    );

    $response->assertStatus(400)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['status', 'message'])
            ->whereAllType([
                'status' => 'string',
                'message' => 'string'
            ])
            ->etc()
        );
});

test('delete comment successful', function () {
    $user = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);

    $comment = $post->comments()->create([
        'content' => 'This is a test comment',
        'user_id' => $user->id
    ]);

    $response = $this->actingAs($user)->delete(
        "api/post/comment/$comment->id/delete"
    );

    $response->assertStatus(200)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['status', 'message'])
            ->whereAllType([
                'status' => 'string',
                'message' => 'string'
            ])
            ->etc()
        );
});

test('delete comment unsuccessful', function () {
    $user = User::factory()->create();
    $user2 = User::factory()->create();

    $post = $user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post'
    ]);

    $comment = $post->comments()->create([
        'content' => 'This is a test comment',
        'user_id' => $user->id
    ]);

    $response = $this->actingAs($user2)->delete(
        "api/post/comment/$comment->id/delete"
    );

    $response->assertStatus(400)
        ->assertJson(fn(AssertableJson $json) => $json
            ->hasAll(['status', 'message'])
            ->whereAllType([
                'status' => 'string',
                'message' => 'string'
            ])
            ->etc()
        );
});
