<?php

use Kirby\Cms\App;
use Kirby\Cms\Page;
use Kirby\Cms\Site;

/**
 * @var App $kirby
 * @var Page $page
 * @var Site $site
 */
?>
<h1><?php echo $page->title()->html() ?></h1>
