<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;

test('create post successful', function () {

    $user=User::factory()->create();

    $response = $this->actingAs($user)->post('api/post/create', [
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'tags' => 'test,post,laravel',
        'image'=>null
    ]);

    $response->assertStatus(200)
    ->assertJson(fn (AssertableJson $json) =>$json
        ->hasAll(['status','message','data'])
        ->whereAllType([
            'status'=>'string',
            'message'=>'string',
            'data'=>'array'
        ]));
});

test('create post unsuccessful', function (){
    $user=User::factory()->create();

    $response = $this->actingAs($user)->post('api/post/create', [
        'title' => '',
        'content' => 'This is a test post body.',
        'category' => 'fashionova',
        'tags' => 'test,post,laravel',
        'image'=>null
    ]);

    $response->assertStatus(422)
    ->assertJson(fn (AssertableJson $json) =>$json
        ->hasAll(['message','errors'])
        ->whereAllType([
            'message'=>'string',
            'errors'=>'array'
        ])
        ->etc()
    );
});

test('publish post successful', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
    ]);
    $post->save();

    $request=$this->actingAs($user)->post('api/post/publish/'.$post->id);

    $request->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message','data'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
                'data'=>'array'
            ])
            ->etc()
        );
});

test('publish post unsuccessful', function(){
    $user=User::factory()->create();
    $post_id =1234;

    $request=$this->actingAs($user)->post("api/post/publish/{$post_id}");

    $request->assertStatus(404)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','error'])
            ->whereAllType([
                'message'=>'string',
                'error'=>'string'
            ])
            ->etc()
        );
});

test('get single post', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
        'is_published'=>true
    ]);

    $this->actingAs($user)->post('api/post/publish/' . $post->id);

    $request=$this->actingAs($user)->get('api/post/single/'.$post->id);

    $request->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message','data'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
                'data'=>'array'
            ])
            ->etc()
        );
});

test('failed to get single post', function(){
    $user=User::factory()->create();
    $post_id =1234;

    $request=$this->actingAs($user)->get("api/post/single/{$post_id}"); 
    $request->assertStatus(404)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','error'])
            ->whereAllType([
                'message'=>'string',
                'error'=>'string'
            ])
            ->etc()
        );
});

test('update post successful', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
        'is_published'=>true
    ]);

    $this->actingAs($user)->post('api/post/publish/' . $post->id);

    $request=$this->actingAs($user)->put('api/post/update/'.$post->id,[
        'title' => 'Updated Test Post',
        'content' => 'This is an updated test post body.',
        'category' => 'technology',
        'tags' => 'updated,test,post,laravel',
        'image'=>null
    ]);

    $request->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message','data'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
                'data'=>'array'
            ])
            ->etc()
        );
});

test('update post unsuccessful', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
        'is_published'=>true
    ]);

    $this->actingAs($user)->post('api/post/publish/' . $post->id);

    $request=$this->actingAs($user)->put('api/post/update/'.$post->id,[
        'title' => '',
        'content' => 'This is an updated test post body.',
        'category' => 'techno',
        'tags' => 'updated,test,post,laravel',
        'image'=>null
    ]);

    $request->assertStatus(422)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','errors'])
            ->whereAllType([
                'message'=>'string',
                'errors'=>'array'
            ])
            ->etc()
        );
});

test('delete post successful', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
        'is_published'=>true
    ]);

    $this->actingAs($user)->post('api/post/publish/' . $post->id);

    $request=$this->actingAs($user)->delete('api/post/delete/'.$post->id);

    $request->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
            ])
            ->etc()
        );
});

test('delete post unsuccessful', function(){
    $user=User::factory()->create();
    $post_id =1234;

    $request=$this->actingAs($user)->delete("api/post/delete/{$post_id}");

    $request->assertStatus(404)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','error'])
            ->whereAllType([
                'message'=>'string',
                'error'=>'string'
            ])
            ->etc()
        );
});

test('search post successful', function(){
    $user=User::factory()->create();
    $post=$user->posts()->create([
        'title' => 'Test Post',
        'content' => 'This is a test post body.',
        'category' => 'fashion',
        'image'=>null,
        'is_published'=>true
    ]);

    $this->actingAs($user)->post('api/post/publish/' . $post->id);

    $request=$this->actingAs($user)->post('api/search',[
        'query'=>'Test Post'
    ]);

    $request->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message','data'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
                'data'=>'array'
            ])
            ->etc()
        );
});