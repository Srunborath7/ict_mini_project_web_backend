<?php

class Helper
{
    public static function redirect($url)
    {
        header("Location: " . $url);
        exit();
    }

    public static function alertAndRedirect($message, $url)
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
