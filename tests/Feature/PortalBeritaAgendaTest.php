<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalBeritaAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_front_page_displays_featured_news_and_upcoming_agenda_radar(): void
    {
        $category = Category::factory()->create(['name' => 'Prestasi & Kompetisi', 'slug' => 'prestasi-kompetisi']);
        $author = User::factory()->editor()->create(['name' => 'Nadia OSIS']);

        $featuredPost = Post::factory()->create([
            'category_id' => $category->id,
            'author_id' => $author->id,
            'title' => 'Delegasi PPLG Siap Demonstrasi Tiga Modul Aplikasi',
            'is_featured' => true,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHour(),
        ]);

        $agenda = Agenda::factory()->create([
            'title' => 'Presentasi Lomba Web Development PPLG',
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(5)->addHours(4),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText($featuredPost->title)
            ->assertSeeText($agenda->title);
    }

    public function test_live_fragment_filter_returns_filtered_articles_without_full_layout(): void
    {
        $catLomba = Category::factory()->create(['name' => 'Info Lomba', 'slug' => 'info-lomba']);
        $catAkademik = Category::factory()->create(['name' => 'Edaran Akademik', 'slug' => 'edaran-akademik']);

        Post::factory()->create([
            'category_id' => $catLomba->id,
            'title' => 'Juara Lomba Web Desain Kampus',
            'status' => Post::STATUS_PUBLISHED,
        ]);

        Post::factory()->create([
            'category_id' => $catAkademik->id,
            'title' => 'Jadwal Pengambilan Rapor Semester Ganjil',
            'status' => Post::STATUS_PUBLISHED,
        ]);

        $response = $this->withHeaders(['X-Fragment-Request' => '1'])
            ->get(route('home', ['kategori' => 'info-lomba']));

        $response->assertOk()
            ->assertSeeText('Juara Lomba Web Desain Kampus')
            ->assertDontSeeText('Jadwal Pengambilan Rapor Semester Ganjil')
            ->assertDontSee('<!DOCTYPE html>', false);
    }

    public function test_osis_editor_submission_and_pembina_review_workflow_records_audit_trail(): void
    {
        $pembina = User::factory()->admin()->create();
        $osisEditor = User::factory()->editor()->create();
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $category = Category::factory()->create();

        $this->actingAs($osisEditor)
            ->post(route('editorial.posts.store'), [
                'title' => 'Liputan Persiapan Pekan Classmeet Antarjurusan BM3',
                'category_id' => $category->id,
                'excerpt' => 'Pengurus OSIS menyusun jadwal cabang futsal, poster cepat, dan adu logika algoritma.',
                'body' => str_repeat('Paragraf liputan lengkap kegiatan siswa SMK Bina Mandiri Multimedia. ', 8),
                'target_audience' => 'students',
                'cover_preset' => '/images/covers/osis-newsroom.jpg',
                'submit_action' => 'submit',
            ])
            ->assertRedirect(route('dashboard.index'));

        $post = Post::query()->firstOrFail();
        $this->assertSame(Post::STATUS_PENDING, $post->status);
        $this->assertGreaterThanOrEqual(1, $post->reading_time_minutes);

        $this->actingAs($student)
            ->get(route('posts.show', $post))
            ->assertForbidden();

        $this->actingAs($student)
            ->post(route('editorial.posts.review', $post), [
                'decision' => 'publish',
            ])
            ->assertForbidden();

        $this->actingAs($pembina)
            ->post(route('editorial.posts.review', $post), [
                'decision' => 'request_revision',
                'note' => 'Mohon lengkapi waktu pembukaan acara di lapangan utama.',
            ])
            ->assertRedirect(route('dashboard.index'));

        $post->refresh();
        $this->assertSame(Post::STATUS_REVISION, $post->status);
        $this->assertSame('Mohon lengkapi waktu pembukaan acara di lapangan utama.', $post->revision_note);

        $this->actingAs($pembina)
            ->post(route('editorial.posts.review', $post), [
                'decision' => 'publish',
                'note' => 'Revisi lengkap, disetujui terbit.',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('dashboard.index'));

        $post->refresh();
        $this->assertSame(Post::STATUS_PUBLISHED, $post->status);
        $this->assertTrue($post->is_featured);
        $this->assertNotNull($post->published_at);
        $this->assertCount(3, $post->revisions);

        $this->actingAs($student)
            ->get(route('posts.show', $post))
            ->assertOk()
            ->assertSeeText($post->title);
    }

    public function test_agenda_calendar_exports_valid_ics_file_and_records_student_rsvp(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $agenda = Agenda::factory()->create([
            'title' => 'Demonstrasi Hasil Karya Lomba PPLG',
            'location' => 'Lab Utama PPLG BM3',
        ]);

        $icsResponse = $this->get(route('agendas.ics', $agenda));

        $icsResponse->assertOk()
            ->assertHeader('Content-Type', 'text/calendar; charset=utf-8')
            ->assertSee('BEGIN:VCALENDAR', false)
            ->assertSee('SUMMARY:[SMK BM3] Demonstrasi Hasil Karya Lomba PPLG', false);

        $this->actingAs($student)
            ->post(route('agendas.rsvp', $agenda), [
                'attendance_status' => 'going',
                'note' => 'Perwakilan Kelas XI PPLG 2',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('agenda_rsvps', [
            'agenda_id' => $agenda->id,
            'user_id' => $student->id,
            'attendance_status' => 'going',
        ]);
    }

    public function test_authenticated_reader_can_bookmark_and_comment_on_published_article(): void
    {
        $student = User::factory()->create();
        $post = Post::factory()->create(['status' => Post::STATUS_PUBLISHED]);

        $this->actingAs($student)
            ->post(route('bookmarks.toggle', $post))
            ->assertRedirect();

        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $student->id,
            'post_id' => $post->id,
        ]);

        $this->actingAs($student)
            ->post(route('comments.store', $post), [
                'body' => 'Informasi jadwalnya sangat jelas dan membantu kelas kami.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_admin_can_provision_teacher_accounts_while_self_registration_is_student_only(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Rizky Siswa Baru',
            'email' => 'rizky.siswa@bm3.sch.id',
            'unit' => 'Kelas XI PPLG 1',
            'role' => User::ROLE_ADMIN,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $registeredStudent = User::query()->where('email', 'rizky.siswa@bm3.sch.id')->firstOrFail();
        $this->assertSame(User::ROLE_STUDENT, $registeredStudent->role);

        $this->actingAs($registeredStudent)
            ->get(route('editorial.users.index'))
            ->assertForbidden();

        $this->actingAs($registeredStudent)
            ->post(route('editorial.users.store'), [
                'name' => 'Akun Ilegal',
                'email' => 'ilegal@bm3.sch.id',
                'role' => User::ROLE_TEACHER,
                'unit' => 'Guru PPLG',
                'password' => 'password123',
            ])
            ->assertForbidden();

        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Rubrik Lama']);

        $this->actingAs($admin)
            ->get(route('editorial.users.index'))
            ->assertOk()
            ->assertSeeText('Manajemen Akun Guru, Jabatan & Pengguna');

        $this->actingAs($admin)
            ->post(route('editorial.users.store'), [
                'name' => 'Dra. Siti Rahmawati, M.Pd.',
                'email' => 'siti.kurikulum@bm3.sch.id',
                'role' => User::ROLE_TEACHER,
                'unit' => 'Wakasek Kurikulum',
                'password' => 'password123',
            ])
            ->assertRedirect(route('editorial.users.index'));

        $teacher = User::query()->where('email', 'siti.kurikulum@bm3.sch.id')->firstOrFail();
        $this->assertSame(User::ROLE_TEACHER, $teacher->role);
        $this->assertSame('Wakasek Kurikulum', $teacher->unit);

        $this->actingAs($admin)
            ->put(route('editorial.users.role', $registeredStudent), [
                'role' => User::ROLE_EDITOR,
                'unit' => 'Pengurus Jurnalistik OSIS',
            ])
            ->assertRedirect(route('editorial.users.index'));

        $this->assertSame(User::ROLE_EDITOR, $registeredStudent->fresh()->role);
        $this->assertSame('Pengurus Jurnalistik OSIS', $registeredStudent->fresh()->unit);

        $this->actingAs($admin)
            ->put(route('editorial.categories.update', $category), ['name' => 'Rubrik Baru BM3'])
            ->assertRedirect(route('dashboard.index'));

        $this->assertSame('Rubrik Baru BM3', $category->fresh()->name);
    }
}
