<div class="modal fade" id="viewScholarshipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Scholarship Details</h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Scholarship Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Scholarship Name</label>
                        <div id="v-sname" class="form-control bg-disabled"></div>
                    </div>

                    <!-- Type -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label fw-bold">Type</label>
                        <div id="v-stype" class="form-control bg-disabled"></div>
                    </div>
                    <!-- Offer Type -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label fw-bold">Offer Type</label>
                        <div id="v-soffer" class="form-control bg-disabled"></div>
                    </div>
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <div id="v-description" class="form-control bg-disabled"></div>
                    </div>

                    <!-- Details -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Details</label>
                        <div id="v-details" class="form-control bg-disabled"></div>
                    </div>

                    <!-- Requirements -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Requirements</label>
                        <div id="viewRequirementsContainer">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="v-renewable" disabled>
                            <label class="form-check-label">
                                Renewable
                                <small class="text-muted d-block mt-1">(Students can reapply for this scholarship in the next cycle if eligible)</small>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="v-exclusive" disabled>
                            <label class="form-check-label">
                                Exclusive Application
                                <small class="text-muted d-block mt-1">(Students cannot apply to any other scholarship once they apply to this one)</small>
                            </label>
                        </div>
                    </div>
                    <!-- Deadline -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label fw-bold">Deadline</label>
                        <div id="v-deadline" class="form-control bg-disabled"></div>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3 col-md-6">
                        <label class="form-label fw-bold">Amount</label>
                        <div id="v-amount" class="form-control bg-disabled"></div>
                    </div>

                    <!-- Sponsor -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sponsor</label>
                        <div id="v-sponsor" class="form-control bg-disabled"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>