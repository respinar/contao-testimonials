<?php

declare(strict_types=1);

/*
 * This file is part of Contao Testimonials.
 *
 * (c) Hamid Peywasti
 *
 * @license MIT
 */

namespace Respinar\TestimonialsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\StringUtil;
use Contao\System;
use Contao\Template;
use Respinar\TestimonialsBundle\Repository\TestimonialRepository;
use Respinar\TestimonialsBundle\Testimonial\TestimonialParser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement('testimonial_list', category: 'testimonials')]
class TestimonialListController extends AbstractContentElementController
{
    public function __construct(
        private readonly TestimonialRepository $repository,
        private readonly TestimonialParser $parser,
    ) {
    }

    protected function getResponse(Template $template, ContentModel $model, Request $request): Response
    {
        $archives   = StringUtil::deserialize($model->testimonial_archives, true);
        $categories = StringUtil::deserialize($model->testimonial_categories, true);
        $featured   = $model->testimonial_featured;
        $limit      = $model->numberOfItems > 0 ? (int) $model->numberOfItems : null;
        $order      = $model->testimonial_order;

        $testimonials = $this->repository->findPublished($archives, $categories, $featured, $order, $limit);

        if (System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest(System::getContainer()->get('request_stack')->getCurrentRequest() ?? Request::create(''))) {
            $model->testimonial_template = 'testimonial_short';
        }

        $template->cards = array_map(
            fn (array $t) => $this->parser->parseTestimonial($t, $model),
            $testimonials,
        );

        return $template->getResponse();
    }
}
