<?php
queue_css_file('guest-user');

$userSearchTypes = [
    'name' => __('Name'),
    'username' => __('Username'),
    'email' => __('Email'),
];
$isFiltered = isset($_GET['search'], $_GET['search-type']);
if ($isFiltered) {
    $searchType = $_GET['search-type'];
    $search = $_GET['search'];
    $pageTitle = __('Browse Guest Users') . ' ' . __('(filtered results: %s total)', $total_results);
} else {
    $searchType = null;
    $search = null;
    $pageTitle = __('Browse Guest Users') . ' ' . __('(%s total)', $total_results);
}
echo head(array('title'=>$pageTitle, 'bodyclass'=>'users guest-user'));
echo flash();
?>

<?php if ($isFiltered && isset($userSearchTypes[$searchType])): ?>
<div id='search-filters'>
    <ul>
        <li>
        <?php echo $userSearchTypes[$searchType] . ': ' . html_escape($search); ?>
        </li>
    </ul>
</div>
<?php endif; ?>

<div class="browse-controls">
    <form id='search-users' method='GET' role="group" aria-labelledby="search-users-button">
        <label id="search-users-type">
            <?php echo __('Search by'); ?>
            <?php echo $this->formSelect('search-type', $searchType, [], $userSearchTypes); ?>
        </label>
        <?php echo $this->formText('search', $search, ['aria-label' => __('Query'), 'aria-describedby' => 'search-users-type', 'id' => null]); ?>
        <button id="search-users-button" type="submit"><?php echo __('Search users'); ?></button>
        <a class="red button" href="<?php echo url(['action' => 'browse']); ?>"><?php echo __('Reset'); ?></a>
    </form>

    <select class="quick-filter" name="quick-filter" aria-label="<?php echo __('Quick Filter'); ?>">
        <option value=""><?php echo __("Quick Filter"); ?></option>
        <option value="<?php echo url('guest-user/user/browse'); ?>"><?php echo __("View All"); ?></option>
        <option value="<?php echo url('guest-user/user/browse', array('active' => 'true')); ?>"><?php echo __("Active"); ?></option>
        <option value="<?php echo url('guest-user/user/browse', array('active' => 'false')); ?>"><?php echo __("Not Active"); ?></option>
    </select>
</div>

<?php echo pagination_links(); ?>
<div class="table-responsive">
    <table id="users">
        <thead>
            <tr>
            <?php $sortLinks = array(
                    __('ID') => 'id',
                    __('Username') => 'username',
                    __('Real Name') => 'name',
                    __('Email') => 'email',
                    __('Role') => 'role',
                    );
            ?>
            <?php echo browse_sort_links($sortLinks,  array('link_tag' => 'th scope="col"', 'list_tag' => '')); ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach( $users as $key => $user ): ?>
            <tr class="<?php if (current_user()->id == $user->id) echo 'current-user '; ?><?php if($key%2==1) echo 'even'; else echo 'odd'; ?><?php if(!$user->active): ?> inactive<?php endif; ?>">
                <td>
                <?php echo metadata($user, 'id'); ?>
                </td>
                <td>
                <?php echo html_escape($user->username); ?> <?php if(!$user->active): ?>(<?php echo __('inactive'); ?>)<?php endif; ?>
                <ul class="action-links group">
                    <?php if (is_allowed($user, 'edit')): ?>
                    <li><?php echo link_to($user, 'edit', __('Edit'), array('class'=>'edit')); ?></li>
                    <?php endif; ?>
                    <?php if (is_allowed($user, 'delete')): ?>
                    <li><?php echo link_to($user, 'delete-confirm', __('Delete'), array('class'=>'delete')); ?></li>
                    <?php endif; ?>
                </ul>
                <?php fire_plugin_hook('admin_users_browse_each', array('user' => $user, 'view' => $this)); ?>
            </td>
                <td><?php echo html_escape($user->name); ?></td>
                <td><?php echo html_escape($user->email); ?></td>
                <td><span class="<?php echo html_escape($user->role); ?>"><?php echo html_escape(__(Inflector::humanize($user->role))); ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php echo pagination_links(); ?>
<?php fire_plugin_hook('admin_users_browse', array('users' => $users, 'view' => $this)); ?>
<script type="text/javascript">
jQuery(document).ready(function() {
    Omeka.quickFilter();
});
</script>
<?php echo foot();?>
