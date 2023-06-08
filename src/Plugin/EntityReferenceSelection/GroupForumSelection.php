<?php

namespace Drupal\group_forum\Plugin\EntityReferenceSelection;

use Drupal\taxonomy\Plugin\EntityReferenceSelection\TermSelection;

/**
 * Plugin implentation to check access to forum terms.
 *
 * @EntityReferenceSelection(
 *   id = "group_forum",
 *   label = @Translation("Forums filtered by Access"),
 *   group = "group_forum",
 *   entity_types = {"taxonomy_term"},
 *   weight = 0
 * )
 */
class GroupForumSelection extends TermSelection {

  /**
   * {@inheritdoc}
   */
  public function getReferenceableEntities($match = NULL, $match_operator = 'CONTAINS', $limit = 0): array {
    $term_storage = $this->entityTypeManager->getStorage('taxonomy_term');
    $options = parent::getReferenceableEntities($match, $match_operator, $limit);
    foreach ($options as $vocabulary => $terms) {
      foreach ($terms as $term_id => $term_label) {
        $term = $term_storage->load($term_id);
        if (!$term->access('view')) {
          unset($options[$vocabulary][$term_id]);
        }
      }
    }
    return $options;
  }

}
