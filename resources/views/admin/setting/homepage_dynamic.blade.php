<div class="tab-pane fade" id="navs-top-dynamic" role="tabpanel">
    <form action="{{ route('admin/setting/homepage-content/save') }}" class="ajax-homepage-content-form" method="post">
        @csrf
        <div class="alert alert-info">
            Update the homepage section titles and menu items below. Use icon classes from Line Awesome, such as <code>las la-book</code>.
        </div>
        <details class="mb-4">
            <summary class="fw-semibold fs-5 mb-3">Advice &amp; Tools</summary>
            <div class="mb-3">
                <label class="form-label">Section title</label>
                <input class="form-control" name="homepage_dynamic_content[tools][title]" value="{{ $homepageContent['tools']['title'] }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Show section</label>
                <select class="form-select" name="homepage_dynamic_content[tools][visible]" required>
                    <option value="1" {{ !empty($homepageContent['tools']['visible']) ? 'selected' : '' }}>Show</option>
                    <option value="0" {{ empty($homepageContent['tools']['visible']) ? 'selected' : '' }}>Hide</option>
                </select>
            </div>
            <div class="homepage-repeat-list" data-repeatable="homepage_dynamic_content[tools][items]">
                @foreach($homepageContent['tools']['items'] as $index => $item)
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Tool item</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Icon class</label>
                            <input class="form-control" name="homepage_dynamic_content[tools][items][{{ $index }}][icon]" value="{{ $item['icon'] }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Title</label>
                            <input class="form-control" name="homepage_dynamic_content[tools][items][{{ $index }}][title]" value="{{ $item['title'] }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Description (one line per line break)</label>
                            <textarea class="form-control" rows="3" name="homepage_dynamic_content[tools][items][{{ $index }}][description]" required>{{ $item['description'] }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Link text</label>
                            <input class="form-control" name="homepage_dynamic_content[tools][items][{{ $index }}][link_text]" value="{{ $item['link_text'] }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Link URL</label>
                            <input class="form-control" name="homepage_dynamic_content[tools][items][{{ $index }}][url]" value="{{ $item['url'] }}" required>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary homepage-add-row">Add tool item</button>
            <template>
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Tool item</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Icon class</label><input class="form-control" name="__PREFIX__[__INDEX__][icon]" value="las la-star" required></div>
                        <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="__PREFIX__[__INDEX__][title]" required></div>
                        <div class="col-md-12"><label class="form-label">Description</label><textarea class="form-control" rows="3" name="__PREFIX__[__INDEX__][description]" required></textarea></div>
                        <div class="col-md-4"><label class="form-label">Link text</label><input class="form-control" name="__PREFIX__[__INDEX__][link_text]" value="View More" required></div>
                        <div class="col-md-8"><label class="form-label">Link URL</label><input class="form-control" name="__PREFIX__[__INDEX__][url]" value="/proparty-list" required></div>
                    </div>
                </div>
            </template>
        </details>

        <details class="mb-4">
            <summary class="fw-semibold fs-5 mb-3">Your Real Estate Guide</summary>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Section title</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][title]" value="{{ $homepageContent['guide']['title'] }}" required>
                </div>
            </div>
            <details class="card card-body mb-3">
                <summary class="fw-semibold">Industry Insights</summary>
                <div class="mt-3">
                    <label class="form-label">Section title</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][industry_title]" value="{{ $homepageContent['guide']['industry_title'] }}" required>
                </div>
                <div class="homepage-repeat-list mt-3" data-repeatable="homepage_dynamic_content[guide][industry_items]">
                    @foreach($homepageContent['guide']['industry_items'] as $index => $item)
                    <div class="card card-body mb-3 homepage-repeat-row">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Industry insight</strong>
                            <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Icon class</label><input class="form-control" name="homepage_dynamic_content[guide][industry_items][{{ $index }}][icon]" value="{{ $item['icon'] }}" required></div>
                            <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="homepage_dynamic_content[guide][industry_items][{{ $index }}][title]" value="{{ $item['title'] }}" required></div>
                            <div class="col-12"><label class="form-label">Link URL</label><input class="form-control" name="homepage_dynamic_content[guide][industry_items][{{ $index }}][url]" value="{{ $item['url'] }}" required></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-outline-primary homepage-add-row">Add industry insight</button>
                <template>
                    <div class="card card-body mb-3 homepage-repeat-row">
                        <div class="d-flex justify-content-between align-items-center mb-2"><strong>Industry insight</strong><button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button></div>
                        <div class="row g-3">
                            <div class="col-md-4"><label class="form-label">Icon class</label><input class="form-control" name="__PREFIX__[__INDEX__][icon]" value="las la-file-alt" required></div>
                            <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="__PREFIX__[__INDEX__][title]" required></div>
                            <div class="col-12"><label class="form-label">Link URL</label><input class="form-control" name="__PREFIX__[__INDEX__][url]" value="javascript:void(0)" required></div>
                        </div>
                    </div>
                </template>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label">Industry link text</label>
                        <input class="form-control" name="homepage_dynamic_content[guide][industry_link_text]" value="{{ $homepageContent['guide']['industry_link_text'] }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Industry link URL</label>
                        <input class="form-control" name="homepage_dynamic_content[guide][industry_link_url]" value="{{ $homepageContent['guide']['industry_link_url'] }}" required>
                    </div>
                </div>
            </details>
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <label class="form-label">Legal Updates title</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][legal_title]" value="{{ $homepageContent['guide']['legal_title'] }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Legal link text</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][legal_link_text]" value="{{ $homepageContent['guide']['legal_link_text'] }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Legal link URL</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][legal_link_url]" value="{{ $homepageContent['guide']['legal_link_url'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Explore button text</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][explore_text]" value="{{ $homepageContent['guide']['explore_text'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Explore button URL</label>
                    <input class="form-control" name="homepage_dynamic_content[guide][explore_url]" value="{{ $homepageContent['guide']['explore_url'] }}" required>
                </div>
            </div>
        </details>

        <details class="mb-4">
            <summary class="fw-semibold fs-5 mb-3">About 99 Hogar</summary>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label class="form-label">Section title</label>
                    <input class="form-control" name="homepage_dynamic_content[property_snapshot][title]" value="{{ $homepageContent['property_snapshot']['title'] }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="6" name="homepage_dynamic_content[property_snapshot][description]" required>{{ $homepageContent['property_snapshot']['description'] }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Read more link text</label>
                    <input class="form-control" name="homepage_dynamic_content[property_snapshot][read_more_text]" value="{{ $homepageContent['property_snapshot']['read_more_text'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Read less link text</label>
                    <input class="form-control" name="homepage_dynamic_content[property_snapshot][read_less_text]" value="{{ $homepageContent['property_snapshot']['read_less_text'] }}" required>
                </div>
            </div>
            <div class="homepage-repeat-list" data-repeatable="homepage_dynamic_content[property_snapshot][items]">
                @foreach($homepageContent['property_snapshot']['items'] as $index => $item)
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>About statistic</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Count source</label>
                            <select class="form-select" name="homepage_dynamic_content[property_snapshot][items][{{ $index }}][metric]" required>
                                <option value="low_budget_flats" {{ ($item['metric'] ?? 'custom') === 'low_budget_flats' ? 'selected' : '' }}>Ahmedabad low-budget flats (up to ₹50 lakh)</option>
                                <option value="properties_for_sale" {{ ($item['metric'] ?? 'custom') === 'properties_for_sale' ? 'selected' : '' }}>Ahmedabad properties for sale</option>
                                <option value="agents" {{ ($item['metric'] ?? 'custom') === 'agents' ? 'selected' : '' }}>Ahmedabad residential agents</option>
                                <option value="residential_projects" {{ ($item['metric'] ?? 'custom') === 'residential_projects' ? 'selected' : '' }}>Ahmedabad residential projects</option>
                                <option value="custom" {{ ($item['metric'] ?? 'custom') === 'custom' ? 'selected' : '' }}>Custom count</option>
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label">Custom count (used only for custom source)</label><input class="form-control" name="homepage_dynamic_content[property_snapshot][items][{{ $index }}][count]" value="{{ $item['count'] }}" required></div>
                        <div class="col-md-3"><label class="form-label">Title</label><input class="form-control" name="homepage_dynamic_content[property_snapshot][items][{{ $index }}][title]" value="{{ $item['title'] }}" required></div>
                        <div class="col-md-3"><label class="form-label">Location</label><input class="form-control" name="homepage_dynamic_content[property_snapshot][items][{{ $index }}][location]" value="{{ $item['location'] }}" required></div>
                        <div class="col-md-3"><label class="form-label">Link URL</label><input class="form-control" name="homepage_dynamic_content[property_snapshot][items][{{ $index }}][url]" value="{{ $item['url'] }}" required></div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary homepage-add-row">Add statistic</button>
            <template>
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2"><strong>About statistic</strong><button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button></div>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Count source</label>
                            <select class="form-select" name="__PREFIX__[__INDEX__][metric]" required>
                                <option value="low_budget_flats">Ahmedabad low-budget flats (up to ₹50 lakh)</option>
                                <option value="properties_for_sale">Ahmedabad properties for sale</option>
                                <option value="agents">Ahmedabad residential agents</option>
                                <option value="residential_projects">Ahmedabad residential projects</option>
                                <option value="custom" selected>Custom count</option>
                            </select>
                        </div>
                        <div class="col-md-3"><label class="form-label">Custom count (used only for custom source)</label><input class="form-control" name="__PREFIX__[__INDEX__][count]" required></div>
                        <div class="col-md-3"><label class="form-label">Title</label><input class="form-control" name="__PREFIX__[__INDEX__][title]" required></div>
                        <div class="col-md-3"><label class="form-label">Location</label><input class="form-control" name="__PREFIX__[__INDEX__][location]" required></div>
                        <div class="col-md-3"><label class="form-label">Link URL</label><input class="form-control" name="__PREFIX__[__INDEX__][url]" value="/proparty-list" required></div>
                    </div>
                </div>
            </template>
        </details>

        <details class="mb-4">
            <summary class="fw-semibold fs-5 mb-3">Top Localities in Ahmedabad</summary>
            <div class="mb-3">
                <label class="form-label">Section title</label>
                <input class="form-control" name="homepage_dynamic_content[localities][title]" value="{{ $homepageContent['localities']['title'] }}" required>
            </div>
            <div class="alert alert-info">
                Property-for-sale totals are calculated from active listings in each matching Ahmedabad locality.
            </div>
            <div class="homepage-repeat-list" data-repeatable="homepage_dynamic_content[localities][items]">
                @foreach($homepageContent['localities']['items'] as $index => $locality)
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Locality card</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Locality name (must match Ahmedabad area)</label>
                            <input class="form-control" name="homepage_dynamic_content[localities][items][{{ $index }}][name]" value="{{ $locality['name'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price range</label>
                            <input class="form-control" name="homepage_dynamic_content[localities][items][{{ $index }}][price_range]" value="{{ $locality['price_range'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Rating (0-5)</label>
                            <input type="number" class="form-control" min="0" max="5" step="0.1" name="homepage_dynamic_content[localities][items][{{ $index }}][rating]" value="{{ $locality['rating'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Review count</label>
                            <input type="number" class="form-control" min="0" name="homepage_dynamic_content[localities][items][{{ $index }}][review_count]" value="{{ $locality['review_count'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Image URL or public path</label>
                            <input class="form-control" name="homepage_dynamic_content[localities][items][{{ $index }}][image]" value="{{ $locality['image'] }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Link URL</label>
                            <input class="form-control" name="homepage_dynamic_content[localities][items][{{ $index }}][url]" value="{{ $locality['url'] }}" required>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary homepage-add-row">Add locality</button>
            <template>
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Locality card</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Locality name (must match Ahmedabad area)</label>
                            <input class="form-control" name="__PREFIX__[__INDEX__][name]" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price range</label>
                            <input class="form-control" name="__PREFIX__[__INDEX__][price_range]" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Rating (0-5)</label>
                            <input type="number" class="form-control" min="0" max="5" step="0.1" name="__PREFIX__[__INDEX__][rating]" value="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Review count</label>
                            <input type="number" class="form-control" min="0" name="__PREFIX__[__INDEX__][review_count]" value="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Image URL or public path</label>
                            <input class="form-control" name="__PREFIX__[__INDEX__][image]" value="new_theme/images/img_1.jpg" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Link URL</label>
                            <input class="form-control" name="__PREFIX__[__INDEX__][url]" value="/proparty-list" required>
                        </div>
                    </div>
                </div>
            </template>
        </details>

        <details class="mb-4">
            <summary class="fw-semibold fs-5 mb-3">Encyclopedia For All New Projects</summary>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Section title</label>
                    <input class="form-control" name="homepage_dynamic_content[encyclopedia][title]" value="{{ $homepageContent['encyclopedia']['title'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Image URL or path from public directory</label>
                    <input class="form-control" name="homepage_dynamic_content[encyclopedia][image]" value="{{ $homepageContent['encyclopedia']['image'] }}" required>
                </div>
            </div>
            <div class="homepage-repeat-list" data-repeatable="homepage_dynamic_content[encyclopedia][features]">
                @foreach($homepageContent['encyclopedia']['features'] as $index => $feature)
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Encyclopedia item</strong>
                        <button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Icon class</label><input class="form-control" name="homepage_dynamic_content[encyclopedia][features][{{ $index }}][icon]" value="{{ $feature['icon'] }}" required></div>
                        <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="homepage_dynamic_content[encyclopedia][features][{{ $index }}][title]" value="{{ $feature['title'] }}" required></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="2" name="homepage_dynamic_content[encyclopedia][features][{{ $index }}][description]" required>{{ $feature['description'] }}</textarea></div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary homepage-add-row">Add encyclopedia item</button>
            <template>
                <div class="card card-body mb-3 homepage-repeat-row">
                    <div class="d-flex justify-content-between align-items-center mb-2"><strong>Encyclopedia item</strong><button type="button" class="btn btn-outline-danger btn-sm homepage-remove-row">Remove</button></div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Icon class</label><input class="form-control" name="__PREFIX__[__INDEX__][icon]" value="la la-file-alt" required></div>
                        <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="__PREFIX__[__INDEX__][title]" required></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" rows="2" name="__PREFIX__[__INDEX__][description]" required></textarea></div>
                    </div>
                </div>
            </template>
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <label class="form-label">Button text</label>
                    <input class="form-control" name="homepage_dynamic_content[encyclopedia][button_text]" value="{{ $homepageContent['encyclopedia']['button_text'] }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Button URL</label>
                    <input class="form-control" name="homepage_dynamic_content[encyclopedia][button_url]" value="{{ $homepageContent['encyclopedia']['button_url'] }}" required>
                </div>
            </div>
        </details>

        <button type="submit" class="btn btn-primary">Save Homepage Content</button>
    </form>
</div>
@push('scripts')
<script>
    documentReady(function () {
        var pane = document.getElementById('navs-top-dynamic');
        if (!pane) return;

        var updateRemoveButtons = function (list) {
            list.querySelectorAll('.homepage-remove-row').forEach(function (button) {
                button.disabled = list.children.length === 1;
            });
        };

        pane.querySelectorAll('.homepage-repeat-list').forEach(function (list) {
            var highestIndex = -1;
            list.querySelectorAll('[name]').forEach(function (input) {
                var match = input.name.match(/\]\[(\d+)\]\[/);
                if (match) highestIndex = Math.max(highestIndex, Number(match[1]));
            });
            list.dataset.nextIndex = highestIndex + 1;
            updateRemoveButtons(list);
        });
        pane.addEventListener('click', function (event) {
            var addButton = event.target.closest('.homepage-add-row');
            if (addButton) {
                var list = addButton.previousElementSibling;
                var template = addButton.nextElementSibling;
                var index = Number(list.dataset.nextIndex || list.children.length);
                var rowHtml = template.innerHTML
                    .replace(/__PREFIX__/g, list.dataset.repeatable)
                    .replace(/__INDEX__/g, index);
                list.insertAdjacentHTML('beforeend', rowHtml);
                list.dataset.nextIndex = index + 1;
                updateRemoveButtons(list);
                return;
            }

            var removeButton = event.target.closest('.homepage-remove-row');
            if (removeButton) {
                var row = removeButton.closest('.homepage-repeat-row');
                var rowList = row.parentElement;
                if (rowList.children.length > 1) {
                    row.remove();
                    updateRemoveButtons(rowList);
                }
            }
        });
    });
</script>
@endpush
