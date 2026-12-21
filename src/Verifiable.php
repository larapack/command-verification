<?php

namespace Larapack\CommandVerification;

trait Verifiable
{
    /**
     * Show a warning and ask the user to confirm before continuing.
     *
     * Uses $message, or the command's $verify property. Without either, the
     * command continues without asking.
     *
     * @param string|null   $message  The warning to show.
     * @param callable|null $callback Runs when the user confirms. Defaults to $this->verified().
     *
     * @return mixed What the callback returns, or null when the user declines.
     */
    protected function verify($message = null, $callback = null)
    {
        $message = $message ?: (property_exists($this, 'verify') ? $this->verify : null);

        if ($message) {
            $this->warn($message);

            if (! $this->confirm('Do you wish to continue?')) {
                $this->comment('Command stopped...');

                return null;
            }
        }

        return $callback ? $callback() : $this->verified();
    }
}
