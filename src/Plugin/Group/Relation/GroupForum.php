<?php

namespace Drupal\group_forum\Plugin\Group\Relation;

use Drupal\Core\Form\FormStateInterface;
use Drupal\group\Plugin\Group\Relation\GroupRelationBase;


/**
 * Provides a content enabler for forum taxonomy terms.
 *
 * @GroupRelationType(
 *   id = "group_forum",
 *   label = @Translation("Group forum"),
 *   description = @Translation("Adds forum containers to groups both publicly and privately."),
 *   entity_type_id = "taxonomy_term",
 *   entity_bundle = "forums",
 *   entity_access = TRUE,
 *   pretty_path_key = "forum",
 *   enforced = TRUE,
 *   reference_label = @Translation("Forum container"),
 *   reference_description = @Translation("The title of the forum container to add to the group"),
 * )
 */
class GroupForum extends GroupRelationBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration(): array {
    $config = parent::defaultConfiguration();
    $config['entity_cardinality'] = 1;
    return $config;
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state): array {
    $form = parent::buildConfigurationForm($form, $form_state);

    // Disable the entity cardinality field as the functionality of this module
    // relies on a cardinality of 1. We don't just hide it, though, to keep a UI
    // that's consistent with other group relations.
    $info = $this->t("This field has been disabled by the plugin to guarantee the functionality that's expected of it.");
    $form['entity_cardinality']['#disabled'] = TRUE;
    $form['entity_cardinality']['#description'] .= '<br /><em>' . $info . '</em>';

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function calculateDependencies(): array {
    $dependencies = parent::calculateDependencies();
    $dependencies['config'][] = 'taxonomy.vocabulary.forums';
    return $dependencies;
  }

}
