<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackendLogicTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_access_home_and_post_detail(): void
    {
        $user = User::factory()->create();
        $post = Post::create([
            'title' => 'Artikel Publik',
            'content' => 'Konten artikel publik.',
            'user_id' => $user->id,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewHas('posts');

        $response = $this->get("/post/{$post->id}");
        $response->assertStatus(200);
        $response->assertViewHas('post');
    }

    public function test_admin_can_crud_post_with_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        // Menggunakan create() alih-alih image() agar tidak bergantung pada ekstensi PHP GD
        $image = UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg');

        // 1. Create (Store)
        $response = $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Judul Baru',
            'content' => 'Isi konten baru.',
            'image' => $image,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post = Post::first();
        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);

        // 2. Update (with new image)
        $newImage = UploadedFile::fake()->create('new-cover.jpg', 100, 'image/jpeg');
        $oldImagePath = $post->image_path;

        $response = $this->actingAs($admin)->put("/admin/posts/{$post->id}", [
            'title' => 'Judul Diubah',
            'content' => 'Isi diubah.',
            'image' => $newImage,
        ]);

        $response->assertRedirect(route('admin.posts.index'));
        $post->refresh();
        $this->assertEquals('Judul Diubah', $post->title);
        Storage::disk('public')->assertMissing($oldImagePath); // Gambar lama harus terhapus
        Storage::disk('public')->assertExists($post->image_path); // Gambar baru harus ada

        // 3. Delete (Destroy)
        $currentImagePath = $post->image_path;
        $response = $this->actingAs($admin)->delete("/admin/posts/{$post->id}");
        
        $response->assertRedirect(route('admin.posts.index'));
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($currentImagePath); // Gambar harus terhapus dari storage
    }

    public function test_non_admin_cannot_crud_posts(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $post = Post::create([
            'title' => 'Artikel Awal',
            'content' => 'Konten awal.',
            'user_id' => $user->id,
        ]);

        // Coba create
        $response = $this->actingAs($user)->post('/admin/posts', [
            'title' => 'Coba Judul',
            'content' => 'Coba konten.',
        ]);
        $response->assertStatus(403);

        // Coba delete
        $response = $this->actingAs($user)->delete("/admin/posts/{$post->id}");
        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_comment_and_delete_own_comment(): void
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        
        $post = Post::create([
            'title' => 'Artikel Keren',
            'content' => 'Konten keren.',
            'user_id' => $user1->id,
        ]);

        // 1. Post Comment (Harus redirect back)
        $response = $this->actingAs($user2)->from("/post/{$post->id}")->post("/post/{$post->id}/comment", [
            'body' => 'Komentar saya yang sangat bermutu.',
        ]);

        $response->assertRedirect("/post/{$post->id}");
        $this->assertDatabaseHas('comments', [
            'body' => 'Komentar saya yang sangat bermutu.',
            'user_id' => $user2->id,
            'post_id' => $post->id,
        ]);

        $comment = Comment::first();

        // 2. Coba Hapus Komentar Orang Lain (Harus 403)
        $response = $this->actingAs($user1)->delete("/comment/{$comment->id}");
        $response->assertStatus(403);

        // 3. Hapus Komentar Sendiri (Sukses)
        $response = $this->actingAs($user2)->from("/post/{$post->id}")->delete("/comment/{$comment->id}");
        $response->assertRedirect("/post/{$post->id}");
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_admin_can_delete_any_comment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        
        $post = Post::create([
            'title' => 'Artikel Keren',
            'content' => 'Konten keren.',
            'user_id' => $admin->id,
        ]);

        $comment = Comment::create([
            'body' => 'Komentar spam',
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        // Admin hapus komentar milik user biasa
        $response = $this->actingAs($admin)->from("/post/{$post->id}")->delete("/comment/{$comment->id}");
        $response->assertRedirect("/post/{$post->id}");
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
