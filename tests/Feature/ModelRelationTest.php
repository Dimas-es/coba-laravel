<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_relations_work_correctly(): void
    {
        // 1. Buat User
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        // 2. Buat Post milik User tersebut
        $post = Post::create([
            'title' => 'Judul Test Artikel',
            'content' => 'Ini adalah konten artikel test.',
            'image_path' => 'images/test.jpg',
            'user_id' => $user->id,
        ]);

        // 3. Buat Comment milik User pada Post tersebut
        $comment = Comment::create([
            'body' => 'Komentar test yang sangat bagus!',
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        // 4. Verifikasi Relasi:
        // A. Relasi dari Post
        $this->assertEquals($user->id, $post->user->id);
        $this->assertCount(1, $post->comments);
        $this->assertEquals($comment->id, $post->comments->first()->id);

        // B. Relasi dari Comment
        $this->assertEquals($user->id, $comment->user->id);
        $this->assertEquals($post->id, $comment->post->id);

        // C. Relasi dari User
        $this->assertCount(1, $user->posts);
        $this->assertEquals($post->id, $user->posts->first()->id);
        $this->assertCount(1, $user->comments);
        $this->assertEquals($comment->id, $user->comments->first()->id);
        
        // D. Verifikasi Cascade On Delete (Hapus Post, Comment harus terhapus)
        $post->delete();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }
}
