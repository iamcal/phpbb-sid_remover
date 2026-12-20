# SID Remover

A phpBB 3.3 extension that stops phpBB adding session IDs (`sid=`) to links for guests and bots.
Forked from [d1g1t/phpbb-sid_remover](https://github.com/d1g1t/phpbb-sid_remover).

## The problem

phpBB adds `?sid=<session id>` to every link it gives a visitor who hasn't sent its cookies yet.
A crawler that never keeps cookies (and doesn't say it's a bot) gets a new session, and so a new
set of URLs, on every page it fetches. To the crawler these all look like new pages, so it
never finishes, and on a busy forum this can look like a DDoS
([phpBB forum thread](https://www.phpbb.com/community/viewtopic.php?t=2662519)).
phpBB doesn't plan to change this in 3.3
([PHPBB-17502](https://tracker.phpbb.com/browse/PHPBB-17502)).

## What this extension does

Links built for guests and bots no longer carry a sid. Logged-in members keep theirs, and pages
that need one (the ACP, which defines `NEED_SID`) are unchanged.

It doesn't stop crawlers that already saved sid URLs from trying them. Redirecting guests' sid
URLs to the same URL without the sid (in nginx, Varnish or `.htaccess`) deals with those; see the
[original README](https://github.com/d1g1t/phpbb-sid_remover#dealing-with-an-ongoing-attack).

The catch: a guest with cookies blocked no longer keeps a session from one page to the next.

## Differences from the original

- Namespace `iamcal/sid_remover`.
- Instead of overriding `append_sid()` with a modified copy, it sets the `session_id` that phpBB's
  own `append_sid()` uses to an empty string for guests and bots. No phpBB code is copied, so
  later phpBB changes to `append_sid()` still apply.
- Tested on PHP 8.5 with phpBB 3.3.16 and 3.3.20; `composer.json` requires PHP >= 7.1.3 (as
  phpBB 3.3 does) instead of exactly 7.0.

## Installation

Copy the files to `ext/iamcal/sid_remover/` in your phpBB directory, then enable "SID Remover"
in ACP > Customise > Extensions, or run `php bin/phpbbcli.php extension:enable iamcal/sid_remover`.
From the command line, run `php bin/phpbbcli.php cache:purge` afterwards too (as the user PHP runs
as): `extension:enable` doesn't always rebuild the cached container the web pages use, so the
extension may not take effect until you do.

If two phpBB installs share one database, copy the files into both before enabling it: the list
of enabled extensions is stored in the database.

## Removal

Disable it in the ACP (or `extension:disable`) at any time.

## License

[GPLv2](license.txt)

## Testing

`test/harness.php` loads a phpBB install, attaches the listener and prints links built for a
guest, member or bot (`php test/harness.php /path/to/phpBB guest`). It doesn't create a session
or enable the extension, so it changes nothing in the database.
