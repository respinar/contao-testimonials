<?php

declare(strict_types=1);

/*
 * This file is part of Contao Testimonials Bundle.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;

// Extend the default palette
PaletteManipulator::create()
	->addLegend('testimonials_legend', 'amg_legend', PaletteManipulator::POSITION_BEFORE)
	->addField('testimonials', 'testimonials_legend', PaletteManipulator::POSITION_APPEND)
	->applyToPalette('default', 'tl_user_group')
;

// Add fields to tl_user_group
$GLOBALS['TL_DCA']['tl_user_group']['fields']['testimonials'] = array
(
	'label'                   => &$GLOBALS['TL_LANG']['tl_user']['testimonials'],
	'inputType'               => 'checkbox',
	'foreignKey'              => 'tl_company_testimonials_archive.title',
	'eval'                    => array('multiple'=>true),
	'sql'                     => array('type'=>'blob', 'length'=>AbstractMySQLPlatform::LENGTH_LIMIT_BLOB, 'notnull'=>false),
	'relation'                => array('type'=>'hasMany', 'load'=>'lazy')
);
