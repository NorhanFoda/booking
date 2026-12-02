# Project map — booking

_Auto-generated structural index (`lib/project-map.sh`). Agents read this FIRST to
locate patterns instead of re-globbing the project. Regenerate when the structure
changes meaningfully: `${CLAUDE_PLUGIN_ROOT}/lib/project-map.sh .`_

- **Stack:** laravel
- **Generated against:** git HEAD `1c3ec6e`

## Key directories

| Area | Path | Count | Examples |
|---|---|---|---|
| Models | `app/Models` | 5 | Booking.php,Event.php Payment.php,PaymentHistory.php |
| Models (flat) | `app` | 37 | CreateNewUser.php,ResetUserPassword.php PasswordValidationRules.php,ProfileValidationRules.php |
| Controllers | `app/Http/Controllers` | 8 | LoginController.php,RegisterController.php BaseApiController.php,BookingController.php |
| Form Requests | `app/Http/Requests` | 8 | LoginRequest.php,RegisterRequest.php BookingRequest.php,PaymentRequest.php |
| Services | `app/Services` | 4 | BookingService.php,EmailNotification.php NotificationService.php,PaymentService.php |
| Actions | `app/Actions` | 2 | CreateNewUser.php,ResetUserPassword.php |
| Migrations | `database/migrations` | 10 | 0001_01_01_000000_create_users_table.php,0001_01_01_000001_create_cache_table.php 0001_01_01_000002_create_jobs_table.php,2024_01_01_000000_create_passkeys_table.php |
| Factories | `database/factories` | 5 | BookingFactory.php,EventFactory.php PaymentFactory.php,PaymentHistoryFactory.php |
| Seeders | `database/seeders` | 3 | DatabaseSeeder.php,EventsTableSeeder.php UsersTableSeeder.php |
| Blade views | `resources/views` | 1 | app.blade.php |
| Feature tests | `tests/Feature` | 11 | AuthenticationTest.php,EmailVerificationTest.php PasswordConfirmationTest.php,PasswordResetTest.php |
| Unit tests | `tests/Unit` | 1 | ExampleTest.php |

## Key dependencies

- **composer:** inertiajs/inertia-laravel,laravel/chisel laravel/fortify,laravel/framework laravel/sanctum,laravel/tinker laravel/wayfinder
- **composer (npm):** @inertiajs/vite,@inertiajs/vue3 @laravel/passkeys,@lucide/vue @vueuse/core,class-variance-authority clsx,laravel-vite-plugin reka-ui,tailwind-merge tailwindcss,tw-animate-css vue,vue-input-otp vue-sonner

## Project knowledge (accumulating — NOT regenerated; agents append here)

<!-- BRIEF-STATUS: UNPRIMED -->
> ⚠ **Not yet primed — populate this now.** The structural index above is only a
> locator; it does NOT carry context. THIS section is what lets later features
> skip re-reading. **The first agent that reads project files in this project
> (the first brainstorm/light-plan) MUST, as a required deliverable, write the
> real contracts it discovered into "Key contracts" below — with `file:method`
> and the actual shape — then flip the status marker comment just above from
> UNPRIMED to PRIMED followed by today's date.** The senior architect verifies
> this happened; leaving it not-yet-primed after reading the project is a MAJOR
> review finding. Don't write vague labels — write contracts a future agent can
> act on without re-reading the file.

This section is the project's memory. Agents read it FIRST for baseline
orientation and append to it after each feature, so later work reuses it instead
of re-exploring. The structural index above is regenerable; this is not — it is
only ever appended to / corrected.

### Key contracts & canonical patterns

_The shape of the things features mirror: the canonical CRUD controller, the API
response envelope, key helpers, the notification/mail path, auth, etc. — each
with the file:method that is the ground truth and a one-line "what it does / what
to call". Verify against the real file before mirroring; this is the index, not a
substitute._

- (none yet — PRIME ME: see the UNPRIMED notice above)

### Per-feature learnings

_After each feature, append one line: what analog it followed + which contracts
it relied on. Related features reuse these._

- (none yet)

### Gotchas

_Non-obvious constraints discovered the hard way (a global scope, a footgun, a
quirk). Each is a future bug avoided._

- (none yet)
