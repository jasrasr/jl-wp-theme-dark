<?php
/** Command Center for the homepage. */
?>
<aside class="jl-command-panel">
    <h2>Command Center</h2>
    <?php if (!empty($args['show_search'])) : ?>
        <?php get_search_form(); ?>
    <?php endif; ?>

    <div class="jl-status-grid">
        <div class="jl-status-row"><span>Primary mission</span><span>Help people</span></div>
        <div class="jl-status-row"><span>Favorite shell</span><span>PowerShell</span></div>
        <div class="jl-status-row"><span>Project storage</span><span>GitHub</span></div>
        <div class="jl-status-row"><span>Lab mode</span><span>AI + web toys</span></div>
    </div>
</aside>
