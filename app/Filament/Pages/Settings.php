<?php

namespace App\Filament\Pages;

use App\Support\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class Settings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 2;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public function mount(SiteSettings $settings): void
    {
        // The saved mailbox password is never sent to the browser
        $this->form->fill([...$settings->all(), 'mail_password' => null]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                        Action::make('testEmail')->label('Send test email')->color('gray')
                            ->action(fn () => $this->sendTestEmail()),
                    ])->sticky(),
                ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Tabs::make('Settings')->contained()->tabs([
                Tab::make('Bookings')->schema([
                    TextInput::make('inbox')->label('Send booking requests to')->required()->email()->maxLength(190)
                        ->helperText('Every request from the website form is emailed here. Visitors do not see this.'),
                    Toggle::make('bookings_open')->label('Accept bookings on the website')
                        ->helperText('Turn off during holidays. Visitors see the message below instead of the form.'),
                    Textarea::make('bookings_closed_message')->label('Message when bookings are off')->required()->rows(2)->maxLength(250),
                ]),
                Tab::make('Email')->columns(2)->schema([
                    TextInput::make('mail_username')->label('Mailbox the website sends from')->required()->email()->maxLength(190),
                    TextInput::make('mail_password')->label('Mailbox password')->password()->revealable()
                        ->autocomplete('new-password')->maxLength(190)
                        ->placeholder(fn (SiteSettings $settings): string => filled($settings->get('mail_password')) ? 'Saved. Leave empty to keep it' : 'Not set yet, emails are not being sent')
                        ->helperText('The same password you use to open this mailbox. It is stored encrypted.'),
                    TextInput::make('mail_from_name')->label('Sender name')->required()->maxLength(60),
                    TextInput::make('mail_host')->label('Mail server')->required()->maxLength(190)
                        ->regex('/^[a-z0-9.-]+$/i')->helperText('Only change this if your hosting company tells you to.'),
                    Select::make('mail_port')->label('Connection')->required()->native(false)->selectablePlaceholder(false)
                        ->options([587 => 'Standard (587)', 465 => 'SSL (465)']),
                ]),
                Tab::make('Social media')->columns(2)->schema([
                    $this->link('facebook', 'Facebook'),
                    $this->link('instagram', 'Instagram'),
                    $this->link('linkedin', 'LinkedIn'),
                    $this->link('x', 'X (Twitter)'),
                    $this->link('tiktok', 'TikTok'),
                    $this->link('youtube', 'YouTube'),
                ]),
            ]),
        ]);
    }

    public function save(SiteSettings $settings): void
    {
        $this->store($settings);

        Notification::make()->success()->title('Settings saved')->send();
    }

    /** Saves first, so the test always uses what is on the screen. */
    public function sendTestEmail(): void
    {
        $settings = app(SiteSettings::class);
        $this->store($settings);

        if (blank($settings->get('mail_password'))) {
            Notification::make()->warning()->title('Add the mailbox password first')
                ->body('Open the Email tab, type the password and try again.')->send();

            return;
        }

        $settings->applyToMail();
        Mail::forgetMailers();

        try {
            Mail::raw('This is a test from your UniHub dashboard. Booking emails are working.', fn ($message) => $message
                ->to($settings->get('inbox'))->subject('UniHub test email'));

            Notification::make()->success()->title('Test email sent')
                ->body('Check '.$settings->get('inbox').', and the spam folder too.')->send();
        } catch (Throwable $e) {
            report($e);

            Notification::make()->danger()->persistent()->title('The test email could not be sent')
                ->body('Check the mailbox address and password. The mail server said: '.Str::limit($e->getMessage(), 200))->send();
        }
    }

    private function store(SiteSettings $settings): void
    {
        abort_unless(static::canAccess(), 403);

        $values = $this->form->getState();

        if (blank($values['mail_password'])) {
            unset($values['mail_password']);
        }

        $settings->save($values);
        $this->data['mail_password'] = null;
    }

    private function link(string $name, string $label): TextInput
    {
        return TextInput::make($name)->label($label)->url()->startsWith(['https://'])->maxLength(250)
            ->placeholder('https://')->validationMessages(['starts_with' => 'Paste the full link, starting with https://']);
    }
}
