<?php

declare(strict_types=1);

/*
 * This file is part of Contao Testimonials.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

namespace Respinar\TestimonialsBundle\Model;

use Contao\Model;

class TestimonialModel extends Model
{
    protected static $strTable = 'tl_company_testimonial';

    public static function listTestimonials(array $row): string
    {
        return '<div class="tl_content_left">' . ($row['title'] ?? '') . '</div>';
    }
}
