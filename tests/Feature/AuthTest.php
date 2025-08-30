<?php

use App\Models\User;
use App\Notifications\WelcomeNotice;
use Illuminate\Support\Facades\Cache;
use App\Notifications\VerifyEmailNotice;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\Fluent\AssertableJson;
use Illuminate\Notifications\AnonymousNotifiable;

test('otp sent successfully', function () {
    Notification::fake();
    
    $name=fake()->unique()->name();
    $email=fake()->unique()->safeEmail();
    $password='Password';

   
    $response = $this->post('api/signup',
        [
            'name'=>$name,
            'email'=>$email,
            'password'=>$password
        ]
    );

    $response->assertStatus(200)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['status','message','data'])
            ->whereAllType([
                'status'=>'string',
                'message'=>'string',
                'data'=>'array'
            ])
            ->etc());
    Notification::assertSentTo(
        new AnonymousNotifiable,
        VerifyEmailNotice::class,
        fn($notifiable, $channels)=> in_array('mail',$channels)
    );
    
});

test('otp request failed', function(){
    Notification::fake();

    $name=fake()->unique()->name();
    $email='invalid-email';
    $password='Password';

    $request=$this->post('api/signup',
        [
            'name'=>$name,
            'email'=>$email,
            'password'=>$password
        ]
    );

    $request->assertStatus(422)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','errors'])
            ->whereAllType([
                'message'=>'string',
                'errors'=>'array'
            ])
            ->etc()
        );
    
    Notification::assertNothingSent();
});

test('email verification successful and signup', function(){
    Notification::fake();
    $name=fake()->unique()->name();
    $email=fake()->unique()->safeEmail();
    $password='Password';
    $token='1234';

    Cache::shouldReceive('get')
        ->once()
        ->with("EMAIL_VERIFICATION_TOKEN_$email")
        ->andReturn($token);
    
    $request=$this->post('api/email/verify',
        [
            'name'=>$name,
            'email'=>$email,
            'password'=>$password,
            'token'=>$token
        ]
    );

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
    
    $this->assertDatabaseHas('users',[
        'name'=>$name,
        'email'=>$email,
    ]);

    $user=User::where('email',$email)->first();

    Notification::assertSentTo(
        $user,
        WelcomeNotice::class,
        fn($notifiable, $channels)=> in_array('mail',$channels)
    );
});

test('email verification failed due to invalid token', function(){
    Notification::fake();
    $name=fake()->unique()->name();
    $email=fake()->unique()->safeEmail();
    $password='Password';
    $token='1234';
    $invalidToken='5678';

    Cache::shouldReceive('get')
        ->once()
        ->with("EMAIL_VERIFICATION_TOKEN_$email")
        ->andReturn($token);
    
    $request=$this->post('api/email/verify',
        [
            'name'=>$name,
            'email'=>$email,
            'password'=>$password,
            'token'=>$invalidToken
        ]
    );

    $request->assertStatus(422)
        ->assertJson(fn (AssertableJson $json)=>$json
            ->hasAll(['message','errors'])
            ->whereAllType([
                'message'=>'string',
                'errors'=>'array',
            ])
            ->etc()
        );
    
    $this->assertDatabaseMissing('users',[
        'name'=>$name,
        'email'=>$email,
    ]);

    Notification::assertNothingSent();
});

test('login successful', function(){
    $password='Password';
    $user=User::factory()->create([
        'password'=>$password
    ]);

    $request=$this->post('api/login',
        [
            'email'=>$user->email,
            'password'=>$password
        ]
    );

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

test('login failed', function(){
    $password='Password';
    $user=User::factory()->create([
        'password'=>$password
    ]);

    $request=$this->post('api/login',
        [
            'email'=>$user->email,
            'password'=>'WrongPassword'
        ]
    );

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
    
