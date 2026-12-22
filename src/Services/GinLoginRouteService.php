<?php

namespace Drupal\gin_login\Services;

use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Routing\RouteMatchInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Class for get the routes of login.
 */
class GinLoginRouteService implements ContainerInjectionInterface {

  /**
   * The module handler service.
   *
   * @var \Drupal\Core\Extension\ModuleHandlerInterface
   */
  protected $moduleHandler;

  /**
   * The request stack.
   *
   * @var \Symfony\Component\HttpFoundation\RequestStack
   */
  protected RequestStack $requestStack;

  /**
   * The current route match.
   *
   * @var \Drupal\Core\Routing\RouteMatchInterface
   */
  protected RouteMatchInterface $routeMatch;

  /**
   * Constructs a GinLoginRouteService object.
   *
   * @param \Drupal\Core\Extension\ModuleHandlerInterface $module_handler
   *   The module handler service.
   * @param \Symfony\Component\HttpFoundation\RequestStack $request_stack
   *   The request stack.
   * @param \Drupal\Core\Routing\RouteMatchInterface $route_match
   *   The current route match.
   */
  public function __construct(ModuleHandlerInterface $module_handler, RequestStack $request_stack, RouteMatchInterface $route_match) {
    $this->moduleHandler = $module_handler;
    $this->requestStack = $request_stack;
    $this->routeMatch = $route_match;
  }

  /**
   * Instantiates a new instance of this class.
   *
   * @param \Symfony\Component\DependencyInjection\ContainerInterface $container
   *   The service container this instance should use.
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('module_handler'),
      $container->get('request_stack'),
      $container->get('current_route_match')
    );
  }

  /**
   * Get route definitions.
   *
   * @return array
   *   The routes of login.
   */
  public function getLoginRouteDefinitions() {
    $route_definitions = [
      'user.login' => [
        'page' => 'page__user__login',
        'template' => 'page--user--login',
        'preprocess functions' => ['gin_login_preprocess_ginlogin'],
      ],
      'user.pass' => [
        'page' => 'page__user__password',
        'template' => 'page--user--password',
        'preprocess functions' => ['gin_login_preprocess_ginlogin'],
      ],
      'user.register' => [
        'page' => 'page__user__register',
        'template' => 'page--user--register',
        'preprocess functions' => ['gin_login_preprocess_ginlogin'],
      ],
      'user.reset.form' => [
        'page' => 'page__user__password',
        'template' => 'page--user--password',
        'preprocess functions' => ['gin_login_preprocess_ginlogin'],
      ],
      'user.logout.confirm' => [
        'page' => 'page__user__logout_confirm',
        'template' => 'page--user--logout-confirm',
        'preprocess functions' => ['gin_login_preprocess_ginlogin'],
      ],
    ];

    $this->moduleHandler->alter('gin_login_route_definitions', $route_definitions);

    return $route_definitions;
  }

  /**
   * Gets the Gin Login route that the current page is shown for.
   *
   * Core renders error pages, e.g. the 403 page of the registration form, in
   * a sub-request for a route like system.403. The page is still shown for
   * the route of the main request, so that route counts as well.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface|null $route_match
   *   (optional) The route match to check. Defaults to the current one.
   *
   * @return string|null
   *   The name of the Gin Login route, or NULL if the current page is not a
   *   Gin Login page.
   */
  public function getCurrentLoginRouteName(?RouteMatchInterface $route_match = NULL): ?string {
    $route_definitions = $this->getLoginRouteDefinitions();
    $route_names = [
      ($route_match ?? $this->routeMatch)->getRouteName(),
      $this->requestStack->getCurrentRequest()?->attributes->get('_route'),
      $this->requestStack->getMainRequest()?->attributes->get('_route'),
    ];
    foreach ($route_names as $route_name) {
      if (is_string($route_name) && isset($route_definitions[$route_name])) {
        return $route_name;
      }
    }
    return NULL;
  }

  /**
   * Checks whether the current page is a Gin Login page.
   *
   * @param \Drupal\Core\Routing\RouteMatchInterface|null $route_match
   *   (optional) The route match to check. Defaults to the current one.
   *
   * @return bool
   *   TRUE if the current page is a Gin Login page, FALSE otherwise.
   */
  public function isLoginPage(?RouteMatchInterface $route_match = NULL): bool {
    return $this->getCurrentLoginRouteName($route_match) !== NULL;
  }

}
