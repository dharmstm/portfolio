# CVE Verification Report

Verification date: 2026-12-09

All 14 verified records below were checked against the MITRE CVE AWG API. CVSS scores and vectors marked as CISA ADP Vulnrichment come from the public CVE record. Medium status was checked where a public article URL was available.

| CVE ID | CVE Status | NVD Status | Medium Status | Researcher Attribution | Technical Verification | Page Created | Remarks |
|---|---|---|---|---|---|---|---|
| CVE-2026-129841 | PUBLISHED (Dec 3, 2026) | ANALYZED (last modified Dec 8, 2026) | Not applicable; Apache advisory | Dharmendra Kumar and whippet (VenusTech ADLab), both listed as reporters | CNA record, NVD API, and Apache mailing-list advisory checked | Yes | Apache OFBiz expression-language injection; CWE-917; NVD CVSS 3.1 8.8 High; fixed in 24.09.09 |
| CVE-2026-128658 | PUBLISHED | Record reachable | Public | GitHub/PDF reference | CVE record and public Medium article reviewed | Yes | CWE-330; CVSS 3.5 |
| CVE-2026-128660 | PUBLISHED | Record reachable | Public | GitHub/PDF reference | CVE record and public Medium article reviewed | Yes | CWE-79; CVSS 4.8 |
| CVE-2026-128661 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-284; CVSS 9.8 |
| CVE-2026-128662 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-538; CVSS 7.5 |
| CVE-2026-128664 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-862/CWE-285; CVSS 8.3 |
| CVE-2026-128665 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-79; CVSS 6.1 |
| CVE-2026-128666 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-79; CVSS 6.1 |
| CVE-2026-128667 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-352; CVSS 7.1 |
| CVE-2026-128668 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | CWE-434; CVSS 8.8 |
| CVE-2026-128669 | PUBLISHED | Record reachable | Public | GitHub/PDF reference | CVE record and public Medium article reviewed | Yes | CWE-384; CVSS 7.1 |
| CVE-2026-128717 | PUBLISHED | Record reachable | Public URL supplied; not separately fetched | GitHub/PDF reference | CVE record reviewed | Yes | Session/cookie CWEs; CVSS 5.4 |
| CVE-2026-128719 | PUBLISHED | Record reachable | Public | GitHub/PDF reference | CVE record and public Medium article reviewed | Yes | Duplicate 128719 entry created once; CWE-200/CWE-204; CVSS 9.8 |
| CVE-2026-30502 | PUBLISHED | Record reachable | Not included | GitHub repository reference | CVE record reviewed | Yes | Reflected XSS; CWE-79; CVSS 8.2 |
| CVE-2026-30503 | NOT FOUND via CVE API | Not verified | Not verified | Unsupported | Not verified | No | Excluded. The identifier was present in the original README/homepage, but no CVE record was returned. |

## Excluded identifiers

- **CVE-2026-12871:** Not substantiated as a valid CVE record; excluded.
- **CVE-2026-128719 duplicate:** Listed twice in the source prompt; represented only once.
- **CVE-2026-30503:** MITRE CVE API returned 404; excluded until an official public record is found.

## CVE-2026-129841 verification notes

- The CNA record describes Apache OFBiz 24.09 before 24.09.09 as affected; NVD's analyzed CPE range begins at 24.09.03 and ends before 24.09.09. The page records both scopes rather than presenting them as identical.
- CVSS 3.1 8.8 High (vector `CVSS:3.1/AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:H/A:H`) is NVD's primary assessment; the CISA ADP secondary assessment matches. The CNA gives a qualitative “important” severity description.
- Public description identifies portal page menu rendering and example/myportal as example applications; it does not identify a source file, endpoint, or parameter. Those details were not invented.
- The CVE record credits Dharmendra Kumar and whippet (VenusTech ADLab) as reporters. This does not establish sole discovery attribution.
- Apache lists 24.09.09 as the fixed release. The exact patch release date, discovery date, and vendor notification date were not verified.
- NVD's API reports the record status as Analyzed, published Dec 3 and last modified Dec 8, 2026. The Apache advisory page was reachable; NVD's public detail page is a client-rendered page, so the structured NVD API was used for its data.

## Verification limitations

- Vendor/NVD enrichment is not claimed for fields not present in the reviewed public records.
- Publication and NVD status were checked at the time of implementation. Records can change and require periodic revalidation.
- Several supplied Medium URLs were not fetched individually. They are not presented as verified public links in the generated cards unless the direct article was confirmed.
