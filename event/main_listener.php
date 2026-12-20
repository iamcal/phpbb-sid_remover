<?php
/**
 *
 * SID Remover. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2025, d1g1t
 * @copyright (c) 2026, Cal Henderson
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace iamcal\sid_remover\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Leaves the session ID out of links built for guests and bots.
 *
 * The original extension overrode append_sid() with a modified copy of it. This version only
 * changes the session ID that phpBB's own append_sid() uses: an empty string (rather than false,
 * which means "use the current session's") makes it build the link without a sid. No phpBB code
 * is copied, so phpBB updates to append_sid() still apply.
 */
class main_listener implements EventSubscriberInterface
{
	/** @var \phpbb\user */
	protected $user;

	public function __construct(\phpbb\user $user)
	{
		$this->user = $user;
	}

	public static function getSubscribedEvents(): array
	{
		return [
			'core.append_sid' => 'remove_sid',
		];
	}

	public function remove_sid($event): void
	{
		// Pages that need a sid (the ACP) define NEED_SID: leave them alone.
		if (defined('NEED_SID'))
		{
			return;
		}

		// Logged-in members keep their sid: without cookies it's what keeps them logged in.
		$data = $this->user->data ?? [];
		if (!empty($data['is_registered']) && empty($data['is_bot']))
		{
			return;
		}

		$event['session_id'] = '';
	}
}
