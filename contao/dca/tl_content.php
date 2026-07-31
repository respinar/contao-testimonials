<?php

declare(strict_types=1);

/*
 * This file is part of Contao Testimonials.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

/*
 * Content elements
 */
$GLOBALS['TL_DCA']['tl_content']['palettes']['testimonial_list'] = '{type_legend},type,headline;{config_legend},testimonial_archives,testimonial_categories,testimonial_featured,numberOfItems,testimonial_order,testimonial_template;{template_legend:hide},customTpl;{protected_legend:hide},protected;{invisible_legend:hide},invisible,start,stop';
$GLOBALS['TL_DCA']['tl_content']['palettes']['testimonial_reader'] = '{type_legend},type,headline;{template_legend:hide},customTpl;{protected_legend:hide},protected;{invisible_legend:hide},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['fields']['testimonial_template'] = [
    'inputType'        => 'select',
    'options_callback' => static function (): array {
        return \Contao\Controller::getTemplateGroup('testimonial_');
    },
    'eval'             => ['tl_class' => 'w50', 'chosen' => true, 'includeBlankOption' => true],
    'sql'              => "varchar(64) NOT NULL default ''",
];

/*
 * Fields
 */
$GLOBALS['TL_DCA']['tl_content']['fields']['testimonial_archives'] = [
    'inputType'  => 'checkbox',
    'foreignKey' => 'tl_company_testimonial_archive.title',
    'eval'       => ['multiple' => true, 'tl_class' => 'clr'],
    'sql'        => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_content']['fields']['testimonial_categories'] = [
    'inputType'  => 'checkbox',
    'foreignKey' => 'tl_company_category.title',
    'eval'       => ['multiple' => true, 'tl_class' => 'clr'],
    'sql'        => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_content']['fields']['testimonial_featured'] = [
    'inputType' => 'select',
    'options'   => ['all', 'featured', 'unfeatured'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['testimonial_featured_options'],
    'eval'      => ['tl_class' => 'w50'],
    'sql'       => "varchar(16) NOT NULL default 'all'",
];

$GLOBALS['TL_DCA']['tl_content']['fields']['testimonial_order'] = [
    'inputType' => 'select',
    'options'   => ['sorting_asc', 'sorting_desc', 'date_asc', 'date_desc', 'random'],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['testimonial_order_options'],
    'eval'      => ['tl_class' => 'w50'],
    'sql'       => "varchar(16) NOT NULL default 'sorting_asc'",
];
