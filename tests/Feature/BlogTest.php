<?php

use App\Enums\PostStatus;
use App\Filament\Resources\Blog\Posts\Pages\CreatePost;
use App\Filament\Resources\Blog\Posts\Pages\EditPost;
use App\Filament\Resources\Blog\Posts\PostResource;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    seedAccessControl();
});

test('public blog lists only published posts', function () {
    $published = Post::factory()->published()->create(['title' => 'Visible Published Post']);
    $draft = Post::factory()->draft()->create(['title' => 'Hidden Draft Post']);

    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);

    $this->get(route('blog.show', $published->slug))
        ->assertOk()
        ->assertSee($published->title);

    $this->get(route('blog.show', $draft->slug))
        ->assertNotFound();
});

test('future scheduled posts are not publicly visible', function () {
    $scheduled = Post::factory()->published()->create([
        'title' => 'Future Post',
        'published_at' => now()->addWeek(),
    ]);

    $this->get(route('blog.index'))->assertOk()->assertDontSee('Future Post');
    $this->get(route('blog.show', $scheduled->slug))->assertNotFound();
});

test('public blog handles an empty state', function () {
    $this->get(route('blog.index'))
        ->assertOk()
        ->assertSee('No published posts yet');
});

test('a super admin can create a draft post through the admin panel', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(CreatePost::class)
        ->fillForm([
            'title' => 'My New Article',
            'slug' => 'my-new-article',
            'excerpt' => 'A short summary.',
            'content' => '<p>Body copy.</p>',
            'status' => PostStatus::Draft->value,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $post = Post::query()->where('slug', 'my-new-article')->firstOrFail();

    expect($post->title)->toBe('My New Article');
    expect($post->status)->toBe(PostStatus::Draft);
    expect($post->author_id)->toBe($admin->getKey());
});

test('publishing a post sets the publication date when left empty', function () {
    $admin = createSuperAdmin();

    Livewire::actingAs($admin)
        ->test(CreatePost::class)
        ->fillForm([
            'title' => 'Published Article',
            'slug' => 'published-article',
            'content' => '<p>Body copy.</p>',
            'status' => PostStatus::Published->value,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $post = Post::query()->where('slug', 'published-article')->firstOrFail();

    expect($post->status)->toBe(PostStatus::Published);
    expect($post->published_at)->not->toBeNull();
});

test('users without publish permission cannot publish posts', function () {
    $user = createUserWithRole('User');
    $user->givePermissionTo(['posts.view', 'posts.create', 'posts.update', 'categories.view']);

    Livewire::actingAs($user)
        ->test(CreatePost::class)
        ->fillForm([
            'title' => 'Should Stay Draft',
            'slug' => 'should-stay-draft',
            'content' => '<p>Body copy.</p>',
            'status' => PostStatus::Published->value,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $post = Post::query()->where('slug', 'should-stay-draft')->firstOrFail();

    expect($post->status)->toBe(PostStatus::Draft);
    expect($post->published_at)->toBeNull();
});

test('users without publish permission cannot publish an existing draft through edit', function () {
    $user = createUserWithRole('User');
    $user->givePermissionTo(['posts.view', 'posts.update', 'categories.view']);
    $post = Post::factory()->draft()->create(['slug' => 'existing-draft']);

    Livewire::actingAs($user)
        ->test(EditPost::class, ['record' => $post->getKey()])
        ->fillForm([
            'title' => 'Existing Draft Updated',
            'slug' => 'existing-draft',
            'content' => '<p>Updated.</p>',
            'status' => PostStatus::Published->value,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $post->refresh();

    expect($post->status)->toBe(PostStatus::Draft);
    expect($post->title)->toBe('Existing Draft Updated');
});

test('a super admin can publish an existing draft', function () {
    $admin = createSuperAdmin();
    $post = Post::factory()->draft()->create(['slug' => 'draft-to-publish']);

    Livewire::actingAs($admin)
        ->test(EditPost::class, ['record' => $post->getKey()])
        ->fillForm([
            'title' => $post->title,
            'slug' => 'draft-to-publish',
            'content' => '<p>Updated.</p>',
            'status' => PostStatus::Published->value,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $post->refresh();

    expect($post->status)->toBe(PostStatus::Published);
    expect($post->published_at)->not->toBeNull();
});

test('users without post permissions cannot access blog administration', function () {
    $user = createUserWithRole('User');

    $this->actingAs($user)
        ->get(PostResource::getUrl('index', isAbsolute: false))
        ->assertForbidden();
});

test('a user with only view permission cannot create posts', function () {
    $user = createUserWithRole('User');
    $user->givePermissionTo('posts.view');

    $this->actingAs($user)
        ->get(PostResource::getUrl('create', isAbsolute: false))
        ->assertForbidden();
});

test('post slugs are unique', function () {
    $author = User::factory()->create();
    Post::factory()->create(['author_id' => $author->getKey(), 'slug' => 'unique-slug']);

    expect(Post::generateUniqueSlug('Unique Slug'))->toBe('unique-slug-2');
});
