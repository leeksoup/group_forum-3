<?php

namespace Drupal\group_forum\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Subscriber for Group Term routes.
 */
class RouteSubscriber extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    // Add new forum container.
    if ($route = $collection->get('entity.group_relationship.create_page')) {
      $copy = clone $route;
      $copy->setPath('group/{group}/forum/create');
      $copy->setDefault('base_plugin_id', 'group_forum');
      $collection->add('entity.group_relationship.group_forum_create_page', $copy);
    }

    // Relate forum container.
    if ($route = $collection->get('entity.group_relationship.add_page')) {
      $copy = clone $route;
      $copy->setPath('group/{group}/forum/add');
      $copy->setDefault('base_plugin_id', 'group_forum');
      $collection->add('entity.group_relationship.group_forum_add_page', $copy);
    }

    // Add acccess checks to forums.
    if ($route = $collection->get('forum.page')) {
      $route->setRequirement('_entity_access', 'taxonomy_term.view');
      $route->setRequirement('taxonomy_term', '\d+');
    }
  }

}
