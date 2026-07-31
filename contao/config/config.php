<?php
declare(strict_types=1);

/*
 * This file is part of Contao Testimonials.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

use Respinar\TestimonialsBundle\Model\TestimonialArchiveModel;
use Respinar\TestimonialsBundle\Model\TestimonialModel;

/*
 * Backend modules
 */
$GLOBALS['BE_MOD']['company']['testimonial_archive'] = [
    'tables' => ['tl_company_testimonial_archive', 'tl_company_testimonial'],
];

// Add permissions
$GLOBALS['TL_PERMISSIONS'][] = 'testimonials';

/*
 * Models
 */
$GLOBALS['TL_MODELS']['tl_company_testimonial_archive'] = TestimonialArchiveModel::class;
$GLOBALS['TL_MODELS']['tl_company_testimonial']       = TestimonialModel::class;
