<?php

declare(strict_types=1);

/*
 * This file is part of Contao Testimonials.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

namespace Respinar\TestimonialsBundle\Testimonial;

use Contao\ContentModel;
use Contao\Date;
use Contao\FrontendTemplate;

final class TestimonialParser
{
    public function parseTestimonial(array $testimonial, ContentModel $model): string
    {
        $template = new FrontendTemplate(
            $model->testimonial_template ?: 'testimonial_short',
        );

        $template->setData($testimonial);

        $class = 'testimonial';

        if (!empty($testimonial['featured'])) {
            $class .= ' featured';
        }

        $template->class = trim($class);

        $template->dateFormatted = !empty($testimonial['date'])
            ? Date::parse(\Contao\Config::get('dateFormat'), (int) $testimonial['date'])
            : '';

        return $template->parse();
    }
}
