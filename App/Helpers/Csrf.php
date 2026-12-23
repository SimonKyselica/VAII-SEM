<?php

namespace App\Helpers;

use Framework\Http\HttpException;
use Framework\Http\Request;

/**
 * Class Csrf
 * Protection against cross-site request forgery: another website could send a form to our application and the browser
 * would add the session cookie of the logged-in user. It does not know the random token though, so we refuse it.
 *
 * AI: generated with Claude (Anthropic).
 *
 * @package App\Helpers
 */
class Csrf
{
    private const KEY = 'csrfToken';

    /**
     * The secret token of this session, created when it is needed for the first time.
     */
    public static function token(): string
    {
        if (!isset($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::KEY];
    }

    /**
     * Hidden input for a view. Every form with method="post" needs it.
     */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::KEY . '" value="' . self::token() . '">';
    }

    /**
     * Refuses a POST request without the right token. Forms send it in a field, postJson() in a header.
     *
     * @throws HttpException
     */
    public static function check(Request $request): void
    {
        if (!$request->isPost()) {
            return;
        }

        // When the files are bigger than post_max_size, PHP throws the whole form away, the token too
        $isUpload = str_starts_with((string)$request->server('CONTENT_TYPE'), 'multipart/form-data');
        if ($isUpload && $_POST === [] && $_FILES === []) {
            throw new HttpException(413, 'The files are too large. Go back and choose smaller ones.');
        }

        $sent = $request->post(self::KEY) ?? $request->server('HTTP_X_CSRF_TOKEN');
        // hash_equals() takes the same time for every wrong token, so the token cannot be guessed by measuring
        if (!is_string($sent) || !hash_equals(self::token(), $sent)) {
            throw new HttpException(400, 'The form has expired. Reload the page and try again.');
        }
    }
}