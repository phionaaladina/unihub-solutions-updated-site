<?php

namespace Tests\Feature;

use App\Filament\Pages\HomePageText;
use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Support\SiteContent;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('images');
        foreach (['hero.image', 'diary.image'] as $photo) {
            Storage::disk('images')->put(config("content.text.$photo"), 'photo');
        }
    }

    private function signIn(): void
    {
        $this->actingAs(User::factory()->create());
    }

    public function test_editing_screens_need_a_login(): void
    {
        foreach (['home-page-text', 'services', 'products', 'faqs'] as $page) {
            $this->get("/admin/$page")->assertRedirect('/admin/login');
        }
        $this->signIn();
        foreach (['home-page-text', 'services', 'products', 'faqs'] as $page) {
            $this->get("/admin/$page")->assertOk();
        }
    }

    public function test_text_changes_show_on_the_website_and_are_escaped(): void
    {
        $this->signIn();

        Livewire::test(HomePageText::class)
            ->set('data.hero.line_1', 'Tech <b>made</b>')
            ->set('data.contact.phone', '+256 700 123 456')
            ->set('data.contact.whatsapp', null)
            ->call('save')
            ->assertHasNoFormErrors();
        $this->app->forgetScopedInstances();

        $this->get('/')->assertOk()
            ->assertSee('Tech <b>made</b>')
            ->assertSee('tel:+256700123456', false)
            ->assertDontSee('wa.me')
            ->assertSee('We listen first.')
            ->assertSee('11:00am – 5:00pm');
    }

    public function test_bad_text_is_refused(): void
    {
        $this->signIn();

        Livewire::test(HomePageText::class)
            ->set('data.hero.line_1', '')
            ->set('data.diary.url', 'javascript:alert(1)')
            ->set('data.contact.email', 'not-an-email')
            ->call('save')
            ->assertHasFormErrors(['hero.line_1', 'diary.url', 'contact.email']);
    }

    public function test_a_service_can_be_added_hidden_and_booked(): void
    {
        $this->signIn();

        Livewire::test(ManageServices::class)
            ->callAction('create', ['title' => 'CCTV Installation', 'text' => 'Eyes on site.', 'icon' => 'camera', 'is_visible' => true])
            ->assertHasNoFormErrors();
        Service::where('title', 'Mobile Apps')->sole()->update(['is_visible' => false]);
        $this->app->forgetScopedInstances();

        $this->assertSame(10, Service::where('title', 'CCTV Installation')->sole()->position);
        $this->get('/')->assertSee('CCTV Installation')->assertDontSee('Mobile Apps');
        $this->assertContains('CCTV Installation', app(SiteContent::class)->topics());
    }

    public function test_a_product_with_a_photo_can_be_added_and_edited(): void
    {
        $this->signIn();

        Livewire::test(ManageProducts::class)
            ->callAction('create', ['title' => 'Projectors', 'text' => 'For class.', 'image' => UploadedFile::fake()->image('p.jpg', 900, 600), 'is_visible' => true])
            ->assertHasNoFormErrors();

        $product = Product::where('title', 'Projectors')->sole();
        $this->assertStringStartsWith('uploads/', $product->image);
        Storage::disk('images')->assertExists($product->image);

        Livewire::test(ManageProducts::class)
            ->callAction(TestAction::make('edit')->table($product), ['title' => 'Projectors & Screens'])
            ->assertHasNoFormErrors();
        $this->assertSame('Projectors & Screens', $product->refresh()->title);

        Livewire::test(ManageProducts::class)
            ->callAction('create', ['title' => 'Bad', 'text' => 'x', 'image' => UploadedFile::fake()->create('x.php', 5, 'text/x-php'), 'is_visible' => true])
            ->assertHasFormErrors(['image']);
    }

    public function test_faqs_can_be_reordered_and_deleted(): void
    {
        $this->signIn();
        $ids = Faq::orderBy('position')->pluck('id');

        Livewire::test(ManageFaqs::class)
            ->call('reorderTable', $ids->reverse()->values()->map(fn ($id) => (string) $id)->all())
            ->callAction(TestAction::make('delete')->table(Faq::find($ids[1])));

        $this->assertSame('Where are you?', app(SiteContent::class)->faqs()->first()->question);
        $this->assertCount(5, app(SiteContent::class)->faqs());
    }

    public function test_the_website_still_loads_without_the_content_tables(): void
    {
        foreach (['site_texts', 'services', 'products', 'faqs'] as $table) {
            Schema::drop($table);
        }

        $this->get('/')->assertOk()->assertSee('Digital access')->assertSee('Cybersecurity')->assertSee('Networking');
    }
}
