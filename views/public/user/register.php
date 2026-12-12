<?php
queue_js_file('guest-user-password');
$pageTitle = get_option('guest_user_register_text') ? get_option('guest_user_register_text') : __('Register');
echo head(['bodyclass' => 'register guest-user', 'title' => $pageTitle]);
?>
<h1><?php echo html_escape($pageTitle); ?></h1>
<?php if ($capabilities = get_option('guest_user_capabilities')): ?>
<div id='capabilities'>
<p>
<?php echo html_escape($capabilities); ?>
</p>
</div>
<?php endif; ?>
<?php echo flash(); ?>
<?php echo $this->form; ?>
<p id='confirm'></p>
<?php echo foot(); ?>
