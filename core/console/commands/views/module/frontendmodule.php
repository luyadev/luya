<?php

/**
 * @var string $name The human readable module name.
 * @var string $ns The namespace where the module is stored in.
 * @var string $luyaText The generator intro text.
 */

echo "<?php\n";
?>

namespace <?= $ns ?>\frontend;

/**
 * <?= $name; ?> Frontend Module.
 *
 * <?= $luyaText; ?> 
 * 
 * @author
 * @since 1.0.0
 */
class Module extends \luya\base\Module
{

}