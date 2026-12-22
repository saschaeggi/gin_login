<?php

namespace Drupal\gin_login\Theme;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Theme\ThemeNegotiatorInterface;
use Drupal\gin_login\Services\GinLoginRouteService;

/**
 * Contains \Drupal\gin_login\Theme\ThemeNegotiator.
 *
 * Credit to jimconte
 * https://jimconte.com/blog/web/dynamic-theme-switching-in-drupal-8.
 */
class ThemeNegotiator implements ThemeNegotiatorInterface {

  /**
   * ConfigFactoryInterface.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected ConfigFactoryInterface $configFactory;

  /**
   * The Gin Login Route Service.
   *
   * @var \Drupal\gin_login\Services\GinLoginRouteService
   */
  protected GinLoginRouteService $ginLoginRouteService;

  /**
   * Constructor for service initialization.
   *
   * @param \Drupal\Core\Config\ConfigFactoryInterface $configFactory
   *   The config factory interface.
   * @param \Drupal\gin_login\Services\GinLoginRouteService $ginLoginRouteService
   *   The Gin Login Route Service.
   */
  public function __construct(ConfigFactoryInterface $configFactory, GinLoginRouteService $ginLoginRouteService) {
    $this->configFactory = $configFactory;
    $this->ginLoginRouteService = $ginLoginRouteService;
  }

  /**
   * RouteMatchInterface.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   Route Match.
   *
   * @return bool
   *   Returns boolean
   */
  public function applies(RouteMatchInterface $route_match) {
    return $this->negotiateRoute($route_match) ? TRUE : FALSE;
  }

  /**
   * RouteMatchInterface.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   Route Match.
   *
   * @return null|string
   *   Returns Null or String.
   */
  public function determineActiveTheme(RouteMatchInterface $route_match) {
    return $this->negotiateRoute($route_match) ?: NULL;
  }

  /**
   * Function that does all of the work in selecting a theme.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   Route Match.
   *
   * @return bool|string
   *   Returns Boolean or String.
   */
  private function negotiateRoute(RouteMatchInterface $route_match) {
    if ($this->ginLoginRouteService->isLoginPage($route_match)) {
      return $this->configFactory->get('system.theme')->get('admin');
    }

    return FALSE;
  }

}
