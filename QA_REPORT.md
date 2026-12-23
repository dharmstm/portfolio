# QA Report

## Automated implementation checks

- **Test type:** Static file and link inventory
- **Result:** 14 individual CVE pages and 1 research index generated
- **Result:** 30503 and 12871 excluded from public research listings
- **Result:** No CVE 128719 duplicate page was generated
- **Result:** Four original 1280×720 SVG cover illustrations validate as XML and have matching CVE-specific file names, titles, and page references.
- **Browser check:** Homepage, research listing, and CVE-128661 article rendered through a local static server; all three cover images loaded at 1280×720.
- **Responsive spot checks:** Hero visual checked at 390px, 768px, and 1440px; the CVE-2026-129841 article and cover were checked at 390px. The article showed no document-level horizontal overflow. Homepage measurements also showed a pre-existing 11px overflow from the unrelated About-section `.reveal-right` element; it was left unchanged to preserve the requested scope.
- **Functional check:** Research search returned one matching result for CVE-2026-129841; the Apache OFBiz application filter returned the same single matching card.
- **CVE-2026-129841:** CNA CVE JSON API and NVD v2 API records checked; Apache advisory reference fetched; official title, reporter credit, and remediation version verified against the CNA record.
- **Cover asset:** CVE-2026-129841 SVG validated at 1280×720; homepage, research-list, and article references use the intended relative paths.
- **Browser console:** No JavaScript or console errors were observed while opening the listing and article or exercising the search and application filter.

## Functional implementation

- Research listing supports text search, application filtering, vulnerability-type filtering, severity filtering, newest/oldest sorting, clear filters, result count, and no-results state.
- The filter implementation uses static DOM records and requires no backend.
- Research pages include breadcrumb navigation, table of contents, metadata, responsive vulnerability tables, CVSS/CWE details, references, and previous/next-style portfolio navigation.
- Existing educational article pages and service pages are preserved.

## Security review

- External links using `target="_blank"` use `rel="noopener noreferrer"`.
- The implementation does not add innerHTML-based rendering or untrusted JavaScript URL handling.
- Shared navigation JavaScript now safely handles static article/listing pages that do not contain the homepage preloader or mobile menu.
- No backend, credentials, secrets, or environment-dependent API keys were added.
- CSP is not claimed as an active GitHub Pages header because GitHub Pages does not allow custom response-header configuration through this static repository.

## Link validation

The following public direct checks were performed:

- MITRE CVE API: 14 published records and 2 missing/excluded identifiers checked.
- Public direct Medium articles: CVE-128658, 128660, 128669, and 128719 fetched successfully.
- 30502 CVE record checked.
- 30503 returned HTTP 404 from the CVE API.
- 12871 returned no public CVE record.

The remaining supplied Medium URLs were not individually fetched and are not shown as verified public article links in the website cards.

## Responsive testing

- CSS breakpoints cover 320/375/390 px, 768 px, 1024 px, 1440 px, and 1920 px layouts.
- Browser spot checks were run at 390 px, 768 px, and 1440 px for the homepage hero and at 390 px for the new article. This is not a full cross-browser/device matrix.

## Remaining limitations

- Lighthouse scores were not measured and are not claimed.
- Full automated cross-browser testing was not executed.
- Vendor patch status requires manual revalidation with the affected project owner.
