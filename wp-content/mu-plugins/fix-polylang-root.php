<?php
/**
 * Fix missing root rewrite rule for Polylang default language (vi)
 * Polylang generates (en)/?$ but skips /?$ for the hidden default lang
 */
add_filter('rewrite_rules_array', function($rules) {
    if (!isset($rules['/?$'])) {
        $new_rules = ['/?$' => 'index.php?lang=vi'];
        $rules = array_merge($new_rules, $rules);
    }
    return $rules;
}, 999);
