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
use Contao\Template;
use Respinar\TestimonialsBundle\Repository\TestimonialRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsContentElement('testimonial_reader', category: 'testimonials')]
class TestimonialReaderController extends AbstractContentElementController
{
    public function __construct(
        private readonly TestimonialRepository $repository,
    ) {
    }

    protected function getResponse(Template $template, ContentModel $model, Request $request): Response
    {
        $alias = (string) ($request->attributes->get('auto_item') ?? $request->query->get('items'));

        $testimonial = $this->repository->findByAlias($alias);

        $template->testimonial = $testimonial;
        $template->model       = $model->row();

        return $template->getResponse();
    }
}
