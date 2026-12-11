// Unconfirmed signups: remind once after 3 days, delete 3 days after the reminder. Daily, WP cron.
// Scope: status pending AND tag "Website signup" AND no tag starting "Downloaded:". Never touches subscribed contacts.
// Every reminded contact gets the tag "Reminded" (tag Reminded + status Subscribed = people who confirmed after the reminder).
if (!wp_next_scheduled('nl_unconfirmed_cleanup')) { wp_schedule_event(time() + 300, 'daily', 'nl_unconfirmed_cleanup'); }
add_action('nl_unconfirmed_cleanup', function () {
$S = '\FluentCrm\App\Models\Subscriber'; $T = '\FluentCrm\App\Models\Tag'; $H = '\FluentCrm\App\Services\Helper';
$logit = function ($msg) {
$old = json_decode((string) get_option('nl_cleanup_log', '[]'), true);
if (!is_array($old)) { $old = array(); }
array_unshift($old, gmdate('Y-m-d H:i') . ' UTC ' . $msg);
update_option('nl_cleanup_log', wp_json_encode(array_slice($old, 0, 30)), false);
};
update_option('nl_cleanup_last_run', gmdate('Y-m-d H:i') . ' UTC', false);
if (!class_exists($S) || !class_exists($T) || !class_exists($H) || !function_exists('fluentcrm_get_subscriber_meta')) { $logit('skipped: FluentCRM classes missing'); return; }
$tag = $T::where('title', 'Website signup')->first();
if (!$tag) { $logit('skipped: tag Website signup not found'); return; }
$rt = $T::where('title', 'Reminded')->first();
if (!$rt) { try { $rt = $T::create(array('title' => 'Reminded', 'slug' => 'reminded')); } catch (\Throwable $e) { $rt = null; $logit('tag Reminded not created: ' . $e->getMessage()); } }
$day = 86400; $now = strtotime(current_time('mysql')); $reminded = array(); $failed = array(); $del = array();
foreach ($S::where('status', 'pending')->filterByTags(array($tag->id))->get() as $s) {
$skip = false; $hasR = false;
foreach ($s->tags as $t) { if (strpos((string) $t->title, 'Downloaded:') === 0) { $skip = true; } if ($t->title === 'Reminded') { $hasR = true; } }
if ($skip) { continue; }
$stamp = (int) fluentcrm_get_subscriber_meta($s->id, '_nl_reminder_sent', 0);
if (!$stamp) {
if (($now - strtotime((string) $s->created_at)) >= 3 * $day && count($reminded) < 50) {
if ($s->sendDoubleOptinEmail()) { fluentcrm_update_subscriber_meta($s->id, '_nl_reminder_sent', time()); $reminded[] = $s->id; $stamp = time(); } else { $failed[] = $s->id; }
}
} elseif ((time() - $stamp) >= 3 * $day) { $del[] = (int) $s->id; }
if ($stamp && $rt && !$hasR) { try { $s->attachTags(array($rt->id)); } catch (\Throwable $e) { $logit('tagging failed for ' . $s->id); } }
}
if (count($del) > 20) {
wp_mail('contact@ravikirans.com', 'Unconfirmed clean-up stopped', 'It would have deleted ' . count($del) . ' contacts (limit 20). Nothing was deleted. Check FluentCRM.');
$logit('STOPPED: ' . count($del) . ' deletions exceed the limit of 20, nothing deleted'); return;
}
if ($del) { $H::deleteContacts($del); }
if ($reminded || $failed || $del) { $logit('reminded: ' . implode(',', $reminded) . ' | remind failed: ' . implode(',', $failed) . ' | deleted: ' . implode(',', $del)); }
});
