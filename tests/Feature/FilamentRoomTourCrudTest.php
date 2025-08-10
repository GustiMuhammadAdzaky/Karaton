<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\RoomTour;
use App\Filament\Resources\RoomTourResource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Filament\Actions\DeleteAction;

class FilamentRoomTourCrudTest extends TestCase
{
    use RefreshDatabase; // Reset database sebelum setiap test agar bersih dan konsisten

    protected $user; // Menyimpan user yang sudah login selama test

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public'); // Menyimulasikan storage agar file upload tidak benar-benar disimpan fisik

        // Membuat user baru dan menganggap user tersebut sudah login untuk akses panel admin
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * Helper untuk cek apakah halaman tertentu ada di resource
     */
    protected function pageExists(string $page): bool
    {
        return array_key_exists($page, RoomTourResource::getPages());
    }

    /**
     * Helper cek apakah validasi unique diimplementasikan
     * Saat ini return false, jadi test terkait unique akan diskip
     */
    protected function hasUniqueValidation(): bool
    {
        return false;
    }

    /**
     * Helper cek apakah sistem permission ada
     * Saat ini return false, jadi test terkait permission akan diskip
     */
    protected function hasPermissionSystem(): bool
    {
        return false;
    }

    // ===== TEST BERHASIL (SUCCESS SCENARIOS) =====

    /** @test */
    public function can_render_list_page()
    {
        // Cek apakah halaman list room tours bisa diakses dan status HTTP 200 (OK)
        $this->get(RoomTourResource::getUrl('index'))
            ->assertSuccessful();
    }

    /** @test */
    public function can_list_room_tours()
    {
        // Buat 5 data room tour dummy di database
        $roomTours = RoomTour::factory()->count(5)->create();

        // Test Livewire list page dan pastikan semua data dummy muncul di tabel
        Livewire::test(RoomTourResource\Pages\ListRoomTours::class)
            ->assertCanSeeTableRecords($roomTours);
    }

    /** @test */
    public function can_render_create_page()
    {
        // Pastikan halaman create room tour bisa dimuat (status 200)
        $this->get(RoomTourResource::getUrl('create'))
            ->assertSuccessful();
    }

    /** @test */
    public function can_create_room_tour()
    {
        // Membuat file gambar palsu untuk form upload
        $fileDetail = UploadedFile::fake()->image('detail.jpg', 800, 600);
        $fileCover = UploadedFile::fake()->image('cover.jpg', 1200, 800);

        // Test Livewire create page: isi form dengan data valid lalu submit create
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => 'Room Tour Create Test',
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create') // Panggil method create di Livewire
            ->assertHasNoFormErrors(); // Pastikan tidak ada error validasi

        // Pastikan data dengan title tersebut tersimpan di database
        $this->assertDatabaseHas('room_tours', [
            'title' => 'Room Tour Create Test',
        ]);

        // Ambil data room tour hasil simpanan
        $roomTour = RoomTour::where('title', 'Room Tour Create Test')->first();

        // Pastikan file gambar detail dan cover tersimpan (tidak null)
        $this->assertNotNull($roomTour->image_detail);
        $this->assertNotNull($roomTour->image_cover);
    }

    /** @test */
    public function can_render_edit_page()
    {
        // Buat data dummy
        $roomTour = RoomTour::factory()->create();

        // Pastikan halaman edit untuk data tersebut dapat diakses dengan status 200
        $this->get(RoomTourResource::getUrl('edit', ['record' => $roomTour]))
            ->assertSuccessful();
    }

    /** @test */
    public function can_retrieve_existing_data_on_edit_page()
    {
        // Buat data dummy
        $roomTour = RoomTour::factory()->create();

        // Test Livewire edit page, pasang parameter record (primary key)
        // Pastikan form sudah berisi data yang sama dengan yang ada di database
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->assertFormSet([
                'title' => $roomTour->title,
                // Bisa tambahkan field lain jika ada
            ]);
    }

    /** @test */
    public function can_update_room_tour()
    {
        // Buat data dummy awal
        $roomTour = RoomTour::factory()->create();

        // Buat file gambar baru palsu untuk update
        $newFileDetail = UploadedFile::fake()->image('new_detail.jpg', 800, 600);
        $newFileCover = UploadedFile::fake()->image('new_cover.jpg', 1200, 800);

        // Test Livewire edit page, isi form dengan data baru lalu simpan
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->fillForm([
                'title' => 'Room Tour Updated',
                'image_detail' => $newFileDetail,
                'image_cover' => $newFileCover,
            ])
            ->call('save') // Panggil method save di Livewire
            ->assertHasNoFormErrors(); // Pastikan tidak ada error validasi

        // Refresh data dari database supaya data terbaru diambil
        $roomTour->refresh();

        // Pastikan title sudah berubah sesuai input baru
        $this->assertEquals('Room Tour Updated', $roomTour->title);
        // Pastikan file gambar detail dan cover sudah ada dan terupdate
        $this->assertNotNull($roomTour->image_detail);
        $this->assertNotNull($roomTour->image_cover);
    }

    /** @test */
    public function can_delete_room_tour()
    {
        // Buat data dummy
        $roomTour = RoomTour::factory()->create();

        // Test Livewire edit page, panggil aksi DeleteAction untuk hapus data
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->callAction(DeleteAction::class);

        // Pastikan data sudah terhapus dari database
        $this->assertModelMissing($roomTour);
    }

    // ===== TEST GAGAL (FAILURE SCENARIOS) =====

    /** @test */
    public function cannot_create_room_tour_without_required_fields()
    {
        // Test create form dengan semua field kosong/null
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => null,
                'image_detail' => null,
                'image_cover' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'title' => 'required',         // Pastikan error required di title
                'image_detail' => 'required',  // Pastikan error required di image_detail
                'image_cover' => 'required',   // Pastikan error required di image_cover
            ]);

        // Pastikan data dengan title null tidak tersimpan
        $this->assertDatabaseMissing('room_tours', [
            'title' => null,
        ]);
    }

    /** @test */
    public function cannot_create_room_tour_with_invalid_title()
    {
        $fileDetail = UploadedFile::fake()->image('detail.jpg');
        $fileCover = UploadedFile::fake()->image('cover.jpg');

        // Test judul lebih dari 100 karakter (maksimal 100 menurut HTML maxlength)
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => str_repeat('a', 101), // Judul 101 karakter
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create')
            ->assertHasFormErrors(['title']); // Pastikan error di title

        // Test judul kosong string
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => '',
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required']); // Error required
    }

    /** @test */
    public function cannot_create_room_tour_with_invalid_image_files()
    {
        // File bukan gambar (pdf)
        $invalidFile = UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf');

        // Test upload file invalid di image_detail
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => 'Valid Title',
                'image_detail' => $invalidFile,
                'image_cover' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->call('create')
            ->assertHasFormErrors(['image_detail']); // Error di image_detail

        // File gambar terlalu besar (> max 10MB)
        $largeFile = UploadedFile::fake()->create('large_image.jpg', 11000, 'image/jpeg'); // 11MB

        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => 'Valid Title',
                'image_detail' => $largeFile,
                'image_cover' => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->call('create')
            ->assertHasFormErrors(['image_detail']); // Error ukuran file besar
    }

    /** @test */
    public function cannot_update_room_tour_with_invalid_data()
    {
        $roomTour = RoomTour::factory()->create();

        // Test update dengan title kosong (null)
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->fillForm([
                'title' => null,
            ])
            ->call('save')
            ->assertHasFormErrors(['title' => 'required']); // Error required

        // Pastikan data lama tetap ada/tidak berubah
        $roomTour->refresh();
        $this->assertNotNull($roomTour->title);
    }

    /** @test */
    public function cannot_update_room_tour_with_duplicate_title()
    {
        // Jika validasi unique tidak diaktifkan, test ini diskip
        if (!$this->hasUniqueValidation()) {
            $this->markTestSkipped('Unique validation is not implemented for title field');
        }

        $existingRoomTour = RoomTour::factory()->create(['title' => 'Existing Title']);
        $roomTour = RoomTour::factory()->create(['title' => 'Original Title']);

        // Coba update room tour dengan title yang sudah ada (duplicate)
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->fillForm([
                'title' => 'Existing Title', // Duplikat
            ])
            ->call('save')
            ->assertHasFormErrors(['title']); // Error duplicate

        // Pastikan title asli tidak berubah karena error validasi
        $roomTour->refresh();
        $this->assertEquals('Original Title', $roomTour->title);
    }

    /** @test */
    public function cannot_delete_room_tour_if_user_has_no_permission()
    {
        // Jika permission system belum diimplementasi, skip test ini
        if (!$this->hasPermissionSystem()) {
            $this->markTestSkipped('Permission system is not implemented for delete action');
        }

        $roomTour = RoomTour::factory()->create();

        // Buat user tanpa izin delete
        $unauthorizedUser = User::factory()->create();
        $this->actingAs($unauthorizedUser);

        // Pastikan tombol delete tidak muncul di halaman edit
        Livewire::test(RoomTourResource\Pages\EditRoomTour::class, [
            'record' => $roomTour->getRouteKey(),
        ])
            ->assertActionHidden(DeleteAction::class);

        // Pastikan data masih ada karena user tidak bisa hapus
        $this->assertModelExists($roomTour);
    }

    /** @test */
    public function cannot_access_edit_page_for_nonexistent_record()
    {
        // Test akses edit untuk record yang tidak ada, harusnya error 404 (not found)
        $this->get(RoomTourResource::getUrl('edit', ['record' => 999999]))
            ->assertStatus(404);
    }

    /** @test */
    public function cannot_access_view_page_for_nonexistent_record()
    {
        // Jika halaman view tidak tersedia, skip test ini
        if (!$this->pageExists('view')) {
            $this->markTestSkipped('View page is not defined for RoomTourResource');
        }

        // Test akses view untuk record yang tidak ada, harusnya error 404
        $this->get(RoomTourResource::getUrl('view', ['record' => 999999]))
            ->assertStatus(404);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_pages()
    {
        // Logout user supaya menjadi guest (tidak login)
        auth()->logout();

        $roomTour = RoomTour::factory()->create();

        // Semua halaman harus redirect ke halaman login karena belum login
        $this->get(RoomTourResource::getUrl('index'))
            ->assertRedirect('/admin/login');

        $this->get(RoomTourResource::getUrl('create'))
            ->assertRedirect('/admin/login');

        $this->get(RoomTourResource::getUrl('edit', ['record' => $roomTour]))
            ->assertRedirect('/admin/login');
    }

    /** @test */
    public function cannot_create_room_tour_with_invalid_image_dimensions()
    {
        // Test ini diskip karena validasi dimensi gambar tidak ada di form
        $this->markTestSkipped('Image dimension validation is not configured in the form');

        // Contoh jika validasi dimensi ditambahkan nanti:
        /*
        $tooSmallImage = UploadedFile::fake()->image('small.jpg', 50, 50);

        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => 'Valid Title',
                'image_detail' => $tooSmallImage,
                'image_cover' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
            ])
            ->call('create')
            ->assertHasFormErrors(['image_detail']);
        */
    }

    /** @test */
    public function create_form_shows_validation_errors()
    {
        // Test ulang form create dengan semua field kosong dan pastikan error validasi muncul
        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => '',
                'image_detail' => null,
                'image_cover' => null,
            ])
            ->call('create')
            ->assertHasFormErrors([
                'title' => 'required',
                'image_detail' => 'required', 
                'image_cover' => 'required',
            ]);
    }

    // ===== TEST EDGE CASE =====

    /** @test */
    public function can_handle_special_characters_in_title()
    {
        // Test title dengan karakter khusus agar tidak error encoding dll
        $fileDetail = UploadedFile::fake()->image('detail.jpg');
        $fileCover = UploadedFile::fake()->image('cover.jpg');
        $titleWithSpecialChars = "Room's Tour & Test #1 - (2024)";

        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => $titleWithSpecialChars,
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('room_tours', [
            'title' => $titleWithSpecialChars,
        ]);
    }

    /** @test */
    public function can_handle_unicode_characters_in_title()
    {
        // Test title dengan karakter unicode (emoji, bahasa lain) agar bisa tersimpan
        $fileDetail = UploadedFile::fake()->image('detail.jpg');
        $fileCover = UploadedFile::fake()->image('cover.jpg');
        $unicodeTitle = "Tur Kamar 测试 🏠";

        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => $unicodeTitle,
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('room_tours', [
            'title' => $unicodeTitle,
        ]);
    }

    /** @test */
    public function can_create_room_tour_with_minimum_valid_data()
    {
        // Test dengan data valid minimal (judul 1 karakter)
        $fileDetail = UploadedFile::fake()->image('detail.jpg', 100, 100);
        $fileCover = UploadedFile::fake()->image('cover.jpg', 100, 100);

        Livewire::test(RoomTourResource\Pages\CreateRoomTour::class)
            ->fillForm([
                'title' => 'A',
                'image_detail' => $fileDetail,
                'image_cover' => $fileCover,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('room_tours', [
            'title' => 'A',
        ]);
    }
}
