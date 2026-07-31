# Contao Testimonials Bundle

A modern testimonials bundle for [Contao CMS](https://contao.org) 5.7+.

## Requirements

- PHP ^8.3
- Contao ^5.7

## Installation

Install via Composer:

```bash
composer require respinar/contao-testimonials
```

## Features

- **Testimonial Archives** — Organize testimonials into separate archives
- **Categories** — Group testimonials by category (e.g. Oil & Gas, Construction)
- **Testimonials** — Full content management with quote, full text, media, company, and person details
- **Content Elements**:
  - *Testimonial List* — Filterable list of testimonials
  - *Testimonial Slider* — Slider display (Twig template)
  - *Testimonial Reader* — Single testimonial detail view
- **Twig Templates** — Fully Twig-based, easy to override

## Backend Usage

1. Go to **Testimonials** in the Contao backend.
2. Create one or more **Archives** (e.g. German, English).
3. Create **Categories** if needed (e.g. Oil & Gas, Construction).
4. Add **Testimonials** inside each archive. Assign categories, fill quote/text, upload media.

## Content Elements

After installation, three new content element types are available in the element list:

| Element | Purpose |
|---|---|
| Testimonial List | Displays a list with filters for archives, categories, featured |
| Testimonial Slider | Same data as List, rendered with a slider template |
| Testimonial Reader | Displays a single testimonial selected by URL alias |

### Element Configuration

- **Archives** — Select which archives to pull testimonials from
- **Categories** — Include only testimonials from selected categories
- **Featured** — Filter by featured status (All / Featured / Unfeatured)
- **Order** — Sorting: manual, date ascending/descending, random
- **Number of items** — Limit the result count

## Twig Templates

Templates live in the bundle `templates/` directory. Override them in your project `templates/` directory using Contao’s standard template override mechanism.

Available templates:

| Template | Path | Purpose |
|---|---|---|
| `testimonial_list.html.twig` | `content_element/testimonial_list.html.twig` | Wrapper for list view |
| `testimonial_slider.html.twig` | `content_element/testimonial_slider.html.twig` | Wrapper for slider view |
| `testimonial_reader.html.twig` | `content_element/testimonial_reader.html.twig` | Single testimonial view |
| `testimonial_card.html.twig` | `testimonial_card.html.twig` | Reusable card component |

To override a template, copy it to your project `templates/` directory under the same relative path. For example, override the list template by creating `templates/content_element/testimonial_list.html.twig` in your project.

### Variables

In list / slider / card templates:

- `testimonials` — Array of testimonial rows
- `model` — Module configuration array

In reader template:

- `testimonial` — Single testimonial row (or `null`)
- `model` — Module configuration array

## Data Structure

### Archives (`tl_testimonial_archive`)

| Field | Description |
|---|---|
| title | Archive title |
| alias | Unique alias |
| jumpTo | Redirect page for reader |
| protected | Restrict access to member groups |
| groups | Allowed member groups (shown when protected is checked) |

### Categories (`tl_testimonial_category`)

| Field | Description |
|---|---|
| title | Category title |
| alias | Unique alias |

### Testimonials (`tl_testimonial`)

| Field | Description |
|---|---|
| pid | Parent archive |
| title | Title |
| alias | Unique alias |
| company | Company name |
| personName | Person name |
| position | Position / role |
| quote | Short quote (HTML) |
| fullText | Full text (HTML) |
| logo | Company logo (file UUID) |
| letterImage | Reference letter image (file UUID) |
| pdf | PDF document (file UUID) |
| categories | Assigned categories (serialized) |
| date | Date |
| featured | Featured flag |
| published | Published flag |
| sorting | Sort order |

## Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

## License

[MIT](LICENSE)
