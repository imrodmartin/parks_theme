<?php

declare(strict_types=1);

namespace Drupal\parks_theme\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\node\NodeInterface;

/**
 * Hook implementations for Parks Theme.
 */
class ParksThemeHooks {

  /**
   * Constructs the Parks Theme hooks.
   */
  public function __construct(
    protected readonly RouteMatchInterface $routeMatch,
  ) {}

  /**
   * Implements hook_preprocess_HOOK() for html.
   *
   * Adds a body class naming the content type on node pages.
   */
  #[Hook('preprocess_html')]
  public function preprocessHtml(array &$variables): void {
    $node = $this->routeMatch->getParameter('node');
    if ($node instanceof NodeInterface) {
      $variables['attributes']['class'][] = 'parks-node-type--' . $node->bundle();
    }
  }

  /**
   * Implements hook_theme_suggestions_HOOK_alter() for page.
   *
   * Adds page--node--TYPE.html.twig, which core doesn't provide.
   */
  #[Hook('theme_suggestions_page_alter')]
  public function themeSuggestionsPageAlter(array &$suggestions, array $variables): void {
    $node = $this->routeMatch->getParameter('node');
    if ($node instanceof NodeInterface) {
      $suggestions[] = 'page__node__' . $node->bundle();
    }
  }

}
