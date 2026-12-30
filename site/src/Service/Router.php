<?php

namespace Newtjam\Component\Launchpad\Site\Service;

use Joomla\CMS\Application\SiteApplication;
use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\RouterViewConfiguration;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Component\Router\Rules\NomenuRules;
use Joomla\CMS\Component\Router\Rules\StandardRules;
use Joomla\CMS\Menu\AbstractMenu;

defined('_JEXEC') or die;

class Router extends RouterView {
  public function __construct(SiteApplication $app, AbstractMenu $menu) {
    $page = new RouterViewConfiguration('page');
    $this->registerView($page);

    parent::__construct($app, $menu);

    $this->attachRule(new MenuRules($this));
    $this->attachRule(new StandardRules($this));
    $this->attachRule(new NomenuRules($this));
  }
}
