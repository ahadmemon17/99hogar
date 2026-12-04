# Static Data Audit: Property List View

Scope: `resources/views/proparty/index.blade.php` only. This report separates hard-coded sample content from fixed interface labels and data already supplied by the controller.

## Hard-Coded or Placeholder Content

| Area in the view | Static content | Recommended dynamic source |
|---|---|---|
| Results tabs | `All (1,370)` is a fixed count. `Best Deals`, `Top Agents`, and `Exclusive` are fixed labels with placeholder radio values. | Use the active `$proparty_all` count for All. Implement each filter/tab against query criteria and derive counts from those result sets, or remove tabs that are not supported. |
| Breadcrumb and page heading | `Flats for Sale in Ahmedabad` and the Home link to `https://www. Property site.com/` are hard-coded. | Build title/breadcrumb/home URL from the selected city, property purpose, and named route. |
| Sort control | The displayed `Relevance` value is fixed even when the request has another sort order. | Reflect the selected request sort and keep it synchronized with the controller's `sort_order` query. |
| Property USP | `Spacious Corner Flat` is repeated for every result in desktop and mobile markup. | Use stored property features/USP fields, or omit this row when the property has no USP. |
| Mobile property description | A fixed 3-BHK promotional paragraph is rendered for every property. | Reuse the current property's description, as the desktop card already does, and provide a neutral fallback only when empty. |
| Mobile transaction label | `New Booking` is fixed for every property. | Derive the text from the property's purpose/listing type or the appropriate stored transaction field. |
| Phone modal location | A sample list of Ahmedabad, Rajkot, Surat, Junagadh, Botad, Kutch, and Dholera is shown for every owner. | Use the actual owner's/property location fields. The owner name, phone, and email are already read from the property relationship. |
| Phone modal image | `new_theme/images/userimg1.jpg` is a fixed image for every owner. | Use the owner's profile image, with the existing generic image only as a fallback. |
| Mobile agent-card copy | `Why Choose Me`, “Offers the best property deals”, and “Highly rated by local customers” are generic fixed claims. The company logo is always `userimg3.jpg`; the CTA links to the general agents list rather than a specific agent. | Use verified agent description/benefits and company logo/profile fields; link to the individual agent page or contact action. The name, company name, service year, area, and profile photo are already sourced from `$mobileAgents`. |
| Desktop right-sidebar agents | Repeated sample names (Priya Varma, Rahul Sharma, Hitesh Patel), company names, operating years, claims, and `javascript://` CTAs are hard-coded. | Render actual agent records, verified fields, and working profile/contact links. |
| Desktop right-sidebar ad CTA | `Contact to Add` is a fixed CTA in an ad-shaped placeholder card. | Link to the actual advertiser or remove the placeholder; the main ad carousel itself is already populated from `$ads`. |

## Already Dynamic

- Property cards are looped from `$proparty_all`; core property fields such as price, area, description, owner, and property images come from the current `Property` record. The default image is a fallback, not sample listing data.
- The result heading's numeric count uses `$proparty_all->count()`, but the separate All tab still shows the hard-coded `1,370`.
- Mobile ad slides use `$ads` records, and mobile agent slides use `$mobileAgents` records.
- Filter options and property feature lists are supplied by controller data; fixed option labels are expected UI copy, but selected values/counts should reflect the active request where applicable.

## Suggested Implementation Order

1. Replace the fixed All count and derive the heading/breadcrumb from the request's active filters.
2. Replace the repeated USP, mobile description, transaction label, and owner location/image with the current property/owner fields.
3. Replace the desktop sample-agent groups and placeholder ad CTA with real records and working links.
4. Replace generic agent claims/logo/CTA in the mobile slider with verified agent data and an individual destination.
5. Verify tab and sort controls actually update the property query; otherwise present them as non-interactive labels or remove them.
