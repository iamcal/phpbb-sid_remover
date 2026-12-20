<?php
// Builds some links with phpBB's append_sid() as a guest, member or bot, with the listener
// attached (or not: "off"). Reads the forum's config and DB, writes nothing.
// usage: php test/harness.php <phpBB root> <guest|member|bot> [need_sid] [off]
// (run it as the web server user, e.g. sudo -u www-data, so cache files keep their owner)
[$_, $root, $who] = $argv;
if (in_array('need_sid', $argv)) define('NEED_SID', true);
$listener_src = file_get_contents(__DIR__ . '/../event/main_listener.php');
define('IN_PHPBB', true);
$phpbb_root_path = rtrim($root, '/') . '/';
$phpEx = 'php';
chdir($phpbb_root_path);
require $phpbb_root_path . 'common.php';
eval('?>' . $listener_src);

global $_SID, $user, $phpbb_dispatcher;
if (!in_array('off', $argv)) {
	$phpbb_dispatcher->addSubscriber(new \iamcal\sid_remover\event\main_listener($user));
}
$_SID = '0123456789abcdef0123456789abcdef';
$user->session_id = $_SID;
$user->data = [
	'guest'  => ['user_id' => 1, 'is_registered' => false, 'is_bot' => false],
	'member' => ['user_id' => 42, 'is_registered' => true, 'is_bot' => false],
	'bot'    => ['user_id' => 7, 'is_registered' => false, 'is_bot' => true],
][$who];

$out = [
	append_sid("viewtopic.php", 't=5&amp;start=20'),
	append_sid("viewtopic.php", ['t' => 5, 'start' => 20]),
	append_sid("index.php"),
	append_sid("viewtopic.php", 'p=9#p9'),
	append_sid("ucp.php", 'mode=logout', true, $user->session_id),
];
echo implode("\n", $out), "\n";
