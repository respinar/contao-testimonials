# AGENTS.md

# Contao Testimonials Bundle

## Project

**Package**

`respinar/contao-testimonials`

**Namespace**

`Respinar\TestimonialsBundle`

## Goal

Develop a modern, reusable, open-source Testimonials Bundle for Contao CMS 5.x.

The bundle should provide a flexible solution for managing customer testimonials, client references and official recommendation letters while following native Contao architecture.

---

# Target Platform

- PHP 8.3+
- Contao 5.7+
- Twig only (no legacy PHP templates)

---

# Philosophy

The bundle should be:

- Lightweight
- Modular
- Extensible
- Framework-friendly
- Easy to customize
- Production-ready

Favor simple architecture in Version 1 while designing for future expansion.

---

# Version 1 Scope

Implement a complete testimonial management system based on the Contao News architecture.

---

# Backend Modules

Create two backend modules.

## Testimonial Archives

Archives are required.

Each testimonial belongs to exactly one archive.

Archive fields:

- title
- jumpTo
- protected

Archives allow developers to:

- separate website sections
- build multilingual websites
- use different reader pages
- organize large collections

Example:

```
Testimonials

    German

    English

    Persian
```

---

## Testimonials

Each testimonial belongs to one archive.

---

# Categories

Testimonials support multiple categories.

Categories are required in Version 1.

Categories are intended for content organization rather than language.

Examples:

- Oil & Gas
- Construction
- Industrial
- Sandwich Panels
- Cold Rooms
- Food Industry

A testimonial may belong to multiple categories.

Frontend modules must support:

- include categories
- exclude categories

---

# Testimonial Entity

Fields:

- archive (required)
- categories (multiple)
- title
- alias
- company
- personName
- position
- quote
- fullText
- logo
- letterImage
- pdf
- date
- featured
- published
- sorting

---

# Frontend Modules

Implement:

- Testimonials List
- Testimonial Reader

Modules should support filtering by:

- archive
- categories
- featured
- published

---

# Templates

Twig only.

Provide:

- testimonial_list.html.twig
- testimonial_slider.html.twig
- testimonial_reader.html.twig
- testimonial_card.html.twig

Templates must be easy to override.

---

# DCA

Use native Contao DCA.

Support:

- child records
- alias generation
- versioning
- publishing
- sorting
- filtering
- searching

---

# Models

Use dedicated Model classes.

Repositories contain query logic.

Avoid SQL inside controllers.

---

# Services

Business logic belongs in services.

Controllers should remain thin.

---

# Assets

Frontend JavaScript is optional.

Do not require jQuery.

Load assets only when necessary.

---

# Accessibility

Generated HTML must be semantic and accessible.

- keyboard navigation
- alt attributes
- ARIA where appropriate

---

# Performance

- Avoid N+1 queries.
- Lazy-load relations where appropriate.
- Load CSS/JS only when modules are rendered.

---

# Future Features (Not Version 1)

Architecture should support future additions without breaking compatibility.

Planned features:

- Client entity
- Project entity
- Product relation
- Ratings
- Video testimonials
- OCR
- AI-generated quotes
- AI summaries
- Schema.org
- REST API
- GraphQL
- Import/Export

---

# Coding Rules

Always:

- use strict types
- use constructor injection
- use readonly where appropriate
- use enums where appropriate
- follow PSR-12

Avoid:

- static helper classes
- duplicated logic
- business logic inside controllers

---

# UI Philosophy

Backend should feel native to Contao.

Frontend output should remain intentionally minimal.

Styling belongs to the website, not the bundle.

---

# Documentation

Document every public class.

Keep README synchronized with implementation.

Provide usage examples.

---

# Testing

Future goals:

- PHPUnit
- Functional tests
- Contao testing environment

Testing is optional for Version 1.

Architecture should make testing straightforward.

---

# Version Roadmap

## Version 1.0

- Archives
- Categories
- Testimonials
- List Module
- Slider Module
- Reader Module

## Version 1.1

- Improved filtering
- Client logos module
- Better template options

## Version 1.2

- Projects integration
- Products integration

## Version 2.0

- Official reference letters
- Structured Data
- Import/Export

---

# Definition of Done

A feature is complete when:

- follows Contao conventions
- uses Twig
- is documented
- supports translations
- backend is functional
- frontend is functional
- contains no debug code

End of file.
