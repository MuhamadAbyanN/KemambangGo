<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\TicketOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** FITUR 5: Akun Pengunjung (masuk, daftar, keluar, Akun Saya) */
class AkunTest extends TestCase
{
    use RefreshDatabase;

    private function pengunjung(): User
    {
        return User::factory()->create(['role' => 'customer', 'email' => 'budi@contoh.id', 'password' => 'rahasia123']);
    }

    public function test_pages_load_and_navbar_shows_login(): void
    {
        $this->get(route('akun.masuk'))->assertOk()->assertSee('Masuk')->assertSee(route('akun.daftar'));
        $this->get(route('akun.daftar'))->assertOk()->assertSee('Daftar Akun');
        $this->get(route('home'))->assertOk()->assertSee(route('akun.masuk'));
    }

    public function test_visitor_registers_as_customer_and_is_logged_in(): void
    {
        $this->post(route('akun.daftar.store'), [
            'name' => 'Budi Santoso', 'email' => 'Budi@Contoh.id', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'setuju' => '1', 'role' => 'admin',
        ])->assertRedirect(route('home'))->assertSessionHas('toast');

        $user = User::query()->where('email', 'budi@contoh.id')->firstOrFail();
        $this->assertSame('customer', $user->role); // role dari form diabaikan
        $this->assertAuthenticatedAs($user);
        $this->get(route('home'))->assertSee('Akun Saya')->assertSee('Budi Santoso');
    }

    public function test_register_validation(): void
    {
        $this->pengunjung();
        $this->from(route('akun.daftar'))->post(route('akun.daftar.store'), [
            'name' => '', 'email' => 'budi@contoh.id', 'password' => 'pendek', 'password_confirmation' => 'beda',
        ])->assertRedirect(route('akun.daftar'))->assertSessionHasErrors(['name', 'email', 'password', 'setuju']);
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_login_logout_and_wrong_password(): void
    {
        $user = $this->pengunjung();

        $this->from(route('akun.masuk'))->post(route('akun.masuk.store'), ['email' => 'budi@contoh.id', 'password' => 'salah'])
            ->assertRedirect(route('akun.masuk'))->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('akun.masuk.store'), ['email' => 'BUDI@contoh.id', 'password' => 'rahasia123'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        // Sudah masuk: halaman masuk/daftar langsung ke Akun Saya.
        $this->get(route('akun.masuk'))->assertRedirect(route('akun.saya'));
        $this->get(route('akun.saya'))->assertOk()->assertSee('budi@contoh.id');

        $this->post(route('akun.keluar'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_admin_cannot_use_visitor_login_and_guest_is_sent_to_login(): void
    {
        $this->admin()->forceFill(['email' => 'admin@contoh.id'])->save();
        $this->post(route('akun.masuk.store'), ['email' => 'admin@contoh.id', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Tamu membuka Akun Saya -> ke halaman masuk pengunjung, lalu kembali setelah masuk.
        $this->get(route('akun.saya'))->assertRedirect(route('akun.masuk'));
        $this->pengunjung();
        $this->post(route('akun.masuk.store'), ['email' => 'budi@contoh.id', 'password' => 'rahasia123'])->assertRedirect(route('akun.saya'));

        // Halaman admin tetap ke Masuk Pengelola dan menolak pengunjung.
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_login_is_rate_limited(): void
    {
        $this->pengunjung();
        foreach (range(1, 5) as $i) {
            $this->post(route('akun.masuk.store'), ['email' => 'budi@contoh.id', 'password' => 'salah']);
        }
        $this->post(route('akun.masuk.store'), ['email' => 'budi@contoh.id', 'password' => 'rahasia123'])->assertStatus(429);
    }

    public function test_orders_and_complaints_made_while_logged_in_appear_in_account(): void
    {
        if (! Route::has('tickets.store') || ! Route::has('complaints.store')) {
            $this->markTestSkipped('Fitur tiket/keluhan belum terpasang.');
        }
        $user = $this->pengunjung();
        $this->actingAs($user);

        $this->post(route('tickets.store'), [
            'visit_date' => today()->toDateString(), 'adult_qty' => 1, 'child_qty' => 0, 'name' => 'Budi', 'contact' => '0812',
        ]);
        $this->post(route('complaints.store'), [
            'category' => Complaint::CATEGORIES[0], 'name' => 'Budi', 'location' => 'Parkir', 'description' => 'Lampu parkir mati sejak kemarin.',
        ]);

        $order = TicketOrder::query()->latest('id')->firstOrFail();
        $complaint = Complaint::query()->latest('id')->firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame($user->id, $complaint->user_id);
        $this->get(route('akun.saya'))->assertOk()->assertSee($order->order_code)->assertSee($complaint->code());

        // Pesanan tamu (belum masuk) tidak dimiliki siapa pun.
        auth()->logout();
        $this->post(route('tickets.store'), [
            'visit_date' => today()->toDateString(), 'adult_qty' => 1, 'child_qty' => 0, 'name' => 'Tamu', 'contact' => '0813',
        ]);
        $this->assertNull(TicketOrder::query()->latest('id')->first()->user_id);
    }
}
