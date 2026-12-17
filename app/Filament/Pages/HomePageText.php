<?php

namespace App\Filament\Pages;

use App\Filament\Support\PhotoUpload;
use App\Models\SiteText;
use App\Support\SiteContent;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class HomePageText extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Website content';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Home page text';

    protected ?string $subheading = 'Pick a section, change the words, then press Save. Changes appear on the website straight away.';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->canManageContent() ?? false;
    }

    public function mount(SiteContent $site): void
    {
        $this->form->fill($site->all());
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save changes')->submit('save')->keyBindings(['mod+s']),
                        Action::make('preview')->label('View website')->color('gray')->url(route('home'), shouldOpenInNewTab: true),
                    ])->sticky(),
                ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('Sections')->contained()->tabs([
                Tab::make('Top banner')->statePath('hero')->columns(2)->schema([
                    $this->line('line_1', 'Big heading, first line', 24),
                    $this->line('line_2', 'Big heading, second line (blue)', 24),
                    $this->line('button_1', 'Main button', 30),
                    $this->line('button_2', 'Second button', 30),
                    PhotoUpload::make('image')->label('Background photo')->required()->columnSpanFull(),
                ]),
                Tab::make('Services')->statePath('services')->columns(2)->schema([
                    $this->label(),
                    $this->line('heading', 'Heading', 60),
                    TagsInput::make('audiences')->label('Built for')->required()->columnSpanFull()
                        ->helperText('Type a word and press Enter to add it.'),
                ]),
                Tab::make('About')->statePath('about')->columns(2)->schema([
                    $this->label()->columnSpanFull(),
                    ...$this->heading(),
                    Textarea::make('text')->label('Introduction')->required()->rows(3)->maxLength(300)->columnSpanFull(),
                    $this->blocks('values', 'Your three values'),
                ]),
                Tab::make('How we work')->statePath('process')->columns(2)->schema([
                    $this->label(),
                    $this->line('heading', 'Heading', 60),
                    $this->blocks('steps', 'The four steps'),
                ]),
                Tab::make('My Digital Diary')->statePath('diary')->columns(2)->schema([
                    $this->label()->columnSpanFull(),
                    ...$this->heading(),
                    Textarea::make('text')->label('Description')->required()->rows(2)->maxLength(200)->columnSpanFull(),
                    TagsInput::make('features')->label('Features')->required()->columnSpanFull()
                        ->helperText('Type a word and press Enter to add it.'),
                    $this->line('button', 'Button', 30),
                    TextInput::make('url')->label('Button link')->required()->url()->rule('starts_with:https://,http://')->maxLength(250),
                    PhotoUpload::make('image')->label('Photo')->required()->columnSpanFull(),
                    $this->line('image_alt', 'Describe the photo (for blind visitors and Google)', 120)->columnSpanFull(),
                ]),
                Tab::make('Products')->statePath('products')->columns(2)->schema([
                    $this->label(),
                    $this->line('button', 'Button', 30),
                    ...$this->heading(),
                ]),
                Tab::make('FAQ')->statePath('faq')->columns(2)->schema([
                    $this->label()->columnSpanFull(),
                    ...$this->heading(),
                ]),
                Tab::make('Contact details')->statePath('contact')->columns(2)->schema([
                    $this->label()->columnSpanFull(),
                    ...$this->heading(),
                    $this->phone('phone', 'Main phone')->required()->helperText('Also shown in the menu at the top.'),
                    $this->phone('phone_2', 'Second phone (optional)'),
                    $this->phone('whatsapp', 'WhatsApp number')->helperText('With country code, for example +256. Leave empty to hide the WhatsApp button.')
                        ->startsWith(['+'])->validationMessages(['starts_with' => 'Start with the country code, for example +256.']),
                    TextInput::make('email')->label('Email shown on the website')->required()->email()->maxLength(190),
                    $this->line('address_1', 'Address, first line', 60),
                    $this->line('address_2', 'Address, second line', 60),
                    Repeater::make('opening_hours')->label('Opening hours')->columnSpanFull()->columns(2)
                        ->minItems(1)->maxItems(7)->addActionLabel('Add a line')->reorderableWithButtons()
                        ->schema([
                            $this->line('days', 'Days', 20),
                            $this->line('hours', 'Hours', 25),
                        ]),
                    $this->line('form_heading', 'Booking form heading', 40),
                    $this->line('form_text', 'Booking form short text', 100),
                ]),
                Tab::make('Google search')->statePath('seo')->schema([
                    $this->line('title', 'Page title', 60)->helperText('Shown in the browser tab, followed by "UniHub Solutions Uganda".'),
                    Textarea::make('description')->label('Description in Google results')->required()->rows(3)->maxLength(200),
                ]),
            ]),
        ]);
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        SiteText::query()->firstOrNew()->fill(['content' => $this->form->getState()])->save();

        Notification::make()->success()->title('Saved')->body('The website has been updated.')->send();
    }

    private function line(string $name, string $label, int $max): TextInput
    {
        return TextInput::make($name)->label($label)->required()->maxLength($max);
    }

    private function label(): TextInput
    {
        return $this->line('label', 'Small label above the heading', 30);
    }

    private function phone(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->tel()->maxLength(25);
    }

    /** @return array<int, TextInput> */
    private function heading(): array
    {
        return [
            $this->line('heading', 'Heading', 40),
            $this->line('highlight', 'Heading, coloured part', 40),
        ];
    }

    /** Fixed number of blocks, because the page layout is designed around it. */
    private function blocks(string $name, string $label): Repeater
    {
        return Repeater::make($name)->label($label)->columnSpanFull()->columns(2)
            ->addable(false)->deletable(false)->reorderableWithButtons()
            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
            ->schema([
                $this->line('title', 'Title', 30),
                $this->line('text', 'Text', 100),
            ]);
    }
}
