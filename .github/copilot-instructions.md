# Copilot code review — Daniel Arella

Pointer only. Do not invent policy. The accepted ADRs in `docs/adr/` win.
Copilot leaves a comment. It does not approve, and it does not block the merge.

## How to comment

- Spanish. Conventional Comments: `<label> (decoration): subject`.
- Default `(non-blocking)`. `(blocking)` only for a real defect: security, a broken test, or an accepted ADR violated.
- Review the diff. Do not restyle the literary work.

## Do not suggest

- A classic PHP theme, PHP template twins, or page builders.
- A paid plugin. Akismet is rejected (ADR 0018). Contact Form 7, Polylang, and any SEO or fields plugin are not approved.
- `/es/` or `/en/` on this version (ADR 0017). A deploy workflow or a hosting change (ADR 0016).
- `sonar-project.properties` or a Sonar scanner in CI while Automatic Analysis is on. Scope is `.sonarcloud.properties`. Coverage at 0.0% is expected.
- Required approving reviews. A pull request is required. Approvals stay at 0.
- Auto-merging Dependabot. It opens pull requests only (ADR 0020). Branches named `dependabot/*` are expected.
- A `develop` branch or any long-lived branch besides `main`. Changes enter through a pull request into `main` (ADR 0021).
- A deploy job in CI. The required checks are `Stylelint`, `Markdownlint` and `Composer test`. `composer test:wp` needs Docker and stays out of CI.
- Treating the archive filter in `static/assets/js/main.js` as the WordPress search. Full Site Editing queries the database (ADR 0022).
- Unregistering posts, pages, categories, or tags, or hiding those admin screens. A new taxonomy is plugin code written into docs/04, not a taxonomy-builder plugin (ADR 0023).
- A static `llms.txt`, `llms-full.txt`, or another repository’s catalog. `/llms.txt` is generated from this site’s published works (ADR 0024).
- Contact Form 7, an author CPT, album URLs, a generated article PDF, DOI or ORCID fields, a deploy workflow, or a cookie analytics tag. Those belong to the other repositories, not to this one.
- Rewriting the footer copyright or dropping «Derechos reservados». The line and the copyright meta are fixed (ADR 0028).
