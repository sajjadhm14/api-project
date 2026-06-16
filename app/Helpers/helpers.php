<?php

declare(strict_types=1);

use App\commen\Api\ApiResponder;
use App\commen\Type\KeyValueType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Route;

if (! function_exists('versioned_asset')) {
    function versioned_asset(string $path): string
    {
        $filePath = public_path($path);
        $version = file_exists($filePath) ? filemtime($filePath) : '';

        return asset($path) . '?v=' . $version;
    }
}

if (! function_exists('error_panel_url')) {
    function error_panel_url(): string
    {
        $request = request();

        if (($request->is('admin') || $request->is('admin/*')) && AppMode::adminEnabled() && Route::has('admin.dashboard')) {
            return route('admin.dashboard');
        }

        if (AppMode::userEnabled() && Route::has('user.dashboard')) {
            return route('user.dashboard');
        }

        return url('/');
    }
}

if (! function_exists('error_login_url')) {
    function error_login_url(): string
    {
        $request = request();

        if (($request->is('admin') || $request->is('admin/*')) && AppMode::adminEnabled() && Route::has('admin.auth.login-form')) {
            return route('admin.auth.login-form');
        }

        if (AppMode::userEnabled() && Route::has('auth.login-form')) {
            return route('auth.login-form');
        }

        return url('/');
    }
}




if (! function_exists('defer_destructor')) {
    function defer_destructor(Closure $fn, string $name = ''): object
    {
        return new class ($fn, $name) {
            public function __construct(public Closure $fn, public string $name)
            {
            }

            public function __destruct()
            {
                if ($this->name) {
                    logger()->info("calling defer for $this->name");
                }

                $fn = $this->fn;
                $fn();
            }
        };
    }
}

if (! function_exists('build_url_with_queries')) {
    /**
     * @param array<string, bool|float|int|string> $params
     */
    function build_url_with_queries(string $baseUrl, array $params): string
    {
        $queryParams = [];
        /**
         * @var array{scheme: string, host: string, port: int, user: string, pass: string, query: string, path: string, fragment: string} $parsedUrl
         */
        $parsedUrl = parse_url($baseUrl);
        parse_str(array_key_exists('query', $parsedUrl) ? $parsedUrl['query'] : '', $queryParams);
        $queryParams += $params;
        if (array_key_exists('port', $parsedUrl)) {
            return sprintf('%s://%s:%s%s?%s', $parsedUrl['scheme'], $parsedUrl['host'], $parsedUrl['port'], $parsedUrl['path'], http_build_query($queryParams));
        }

        return sprintf('%s://%s%s?%s', $parsedUrl['scheme'], $parsedUrl['host'], $parsedUrl['path'], http_build_query($queryParams));
    }
}

if (! function_exists('scope_logger')) {
    /**
     * @param mixed ...$context
     */
    function scope_logger(
        string $message,
        string $scope,
        string $type,
        ...$context
    ): void {
        $root_context = [
            'scope' => $scope,
        ];

        if ($len = count($context)) {
            if ($len % 2 !== 0) {
                $len--;
            }
            for ($i = 0; $i < $len; $i = $i + 2) {
                $root_context[$context[$i]] = $context[$i + 1];
            }
        }

        logger()->{$type}($message, $root_context);
    }
}

if (! function_exists('scope_logger_error')) {
    /**
     * @param mixed ...$context
     */
    function scope_logger_error(
        string $message,
        string $scope,
        ...$context
    ): void {
        scope_logger($message, $scope, 'error', ...$context);
    }
}

if (! function_exists('scope_logger_info')) {
    /**
     * @param mixed ...$context
     */
    function scope_logger_info(
        string $message,
        string $scope,
        ...$context
    ): void {
        scope_logger($message, $scope, 'info', ...$context);
    }
}

if (! function_exists('scope_logger_debug')) {
    /**
     * @param mixed ...$context
     */
    function scope_logger_debug(
        string $message,
        string $scope,
        ...$context
    ): void {
        scope_logger($message, $scope, 'debug', ...$context);
    }
}

if (! function_exists('scope_logger_warning')) {
    /**
     * @param mixed ...$context
     */
    function scope_logger_warning(
        string $message,
        string $scope,
        ...$context
    ): void {
        scope_logger($message, $scope, 'warning', ...$context);
    }
}

if (! function_exists('carbonToJalaliTime')) {
    function carbonToJalaliTime(Carbon|null $time): string|null
    {
        return $time?->toJalali()->format('h:m:s');
    }
}

if (! function_exists('carbonToJalaliDateTime')) {
    function carbonToJalaliDateTime(Carbon|null $time): string|null
    {
        return $time ? strtr($time->toJalali()->format('Y-m-d h:m:s'), ['-' => '/']) : null;
    }
}

if (! function_exists('carbonToJalaliDate')) {
    function carbonToJalaliDate(Carbon|null $time): string|null
    {
        return $time ? strtr($time->toJalali()->format('Y-m-d'), ['-' => '/']) : null;
    }
}


if (! function_exists('key_value_type_object')) {
    function key_value_type_object(
        mixed $title,
        mixed $value,
        mixed $other = null,
    ): KeyValueType {
        return new KeyValueType(
            title: $title,
            value: $value,
            other: $other
        );
    }
}

if (! function_exists('authPayloadManager')) {
    function authPayloadManager(PanelTypeEnum $panel_type, string $type = 'login'): AuthPayloadManager
    {
        return new AuthPayloadManager(panel_type: $panel_type, type: $type);
    }
}

if (! function_exists('get_storage_file')) {
    function get_storage_file(string $path): string
    {
        return asset(path: \Illuminate\Support\Facades\Storage::url($path));
    }
}


if (! function_exists('normalize_words')) {
    function normalize_words(string $message): string
    {
        $search = ['ي', 'ى', 'ة', 'ك', '‌', ' ']; // includes half-space
        $replace = ['ی', 'ی', 'ه', 'ک', '', ''];

        return str_replace($search, $replace, $message);
    }
}

if (! function_exists('enumValue')) {
    function enumValue(int|string|BackedEnum $enum): string|int
    {
        return is_string($enum) || is_int($enum)
            ? $enum
            : $enum->value;
    }
}

if (! function_exists('realIp')) {
    function realIp(): string
    {
        return Context::get('real_ip');
    }
}

if (! function_exists('micro_rand')) {
    function micro_rand(): string
    {
        return ((int)(microtime(true) * 1000)) . rand(1000, 9999);
    }
}

if (! function_exists('authUser')) {
    function authUser(string|null $guard = null): User|null
    {
        return Auth::userDomain($guard);
    }
}


if (! function_exists('api_request_id')) {
    function api_request_id(): string
    {
        $ctx = Context::get('request_id');

        if (is_string($ctx) && $ctx !== '') {
            return $ctx;
        }

        $headerId = request()->headers->get('X-Request-Id')
            ?? request()->headers->get('X-Correlation-Id');

        return is_string($headerId) && $headerId !== ''
            ? $headerId
            : (string)Str::uuid();
    }
}

if (! function_exists('responder')) {
    function responder(): ApiResponder
    {
        return app()->make(ApiResponder::class);
    }
}

if (! function_exists('containsLink')) {
    function containsLink(string $text): bool
    {
        if (preg_match('/([a-z0-9]{2,}:\/\/|www\.)[^\s<>"\'()]+/i', $text)) {
            return true;
        }

        if (preg_match('/(?:[a-z0-9-]+\.)+[a-z]{2,}(?::\d{2,5})?(?:\/.*)?/i', $text)) {
            return true;
        }

        if (preg_match('/((?:\d{1,3}\.){3}\d{1,3})(?::\d{2,5})?(?:\/.*)?/', $text, $matches)) {
            if (filter_var($matches[1], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('otp_seconds_remaining')) {
    /**
     * Whole seconds until expiry. Carbon 3's diffInSeconds() can return a float; UI countdown needs an int.
     */
    function otp_seconds_remaining(\DateTimeInterface $expiresAt): int
    {
        $until = Carbon::parse($expiresAt)->getTimestamp();
        $nowTs = now()->getTimestamp();

        return max(0, $until - $nowTs);
    }
}

if (!function_exists('otp_seconds_remaining')) {
    /**
     * Whole seconds until expiry. Carbon 3's diffInSeconds() can return a float; UI countdown needs an int.
     */
    function otp_seconds_remaining(\DateTimeInterface $expiresAt): int
    {
        $until = Carbon::parse($expiresAt)->getTimestamp();
        $nowTs = now()->getTimestamp();

        return max(0, $until - $nowTs);
    }
}
