<?php

class Helper
{
    public static function redirect(string $url): void
    {
        header("Location: " . $url);
        exit();
    }

    public static function alertAndRedirect(string $message, string $url): void
    {
        $safeMessage = addslashes($message);
        echo "
            <script>
                alert('{$safeMessage}');
                window.location.href = '{$url}';
            </script>
        ";
        exit();
    }
}

