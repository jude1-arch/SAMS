<div class="modal fade" id="editScholarshipModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <form id="edit-scholarship-form" method="PUT" action="<?= BASE_URL ?>/api/scholarship">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Scholarship</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Scholarship Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Scholarship Name <span class="text-danger">*</span></label>
                            <input type="text" name="e-scholarship-name" id="editScholarshipName" class="form-control">
                            <small id="e-scholarship-name-err" class="text-danger"></small>
                        </div>

                        <!-- Type -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
                            <select name="e-scholarship-type" id="editScholarshipType" class="form-select">
                                <option value="Non-Academic">Non-Academic</option>
                                <option value="Academic">Academic</option>
                            </select>
                            <small id="e-scholarship-type-err" class="text-danger"></small>
                        </div>
                        <!-- Offer Type -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-bold">Offer Type <span class="text-danger">*</span></label>
                            <select name="e-scholarship-offer-type" id="editScholarshipOffer" class="form-select">
                                <option value="Public">Public</option>
                                <option value="Private">Private</option>
                            </select>
                            <small id="e-scholarship-offer-type-err" class="text-danger"></small>
                        </div>
                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                            <input type="text" name="e-scholarship-description" id="editScholarshipDescription" class="form-control">
                            <small id="e-scholarship-description-err" class="text-danger"></small>
                        </div>

                        <!-- Details -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Details</label>
                            <textarea name="e-scholarship-details" id="editScholarshipDetails" class="form-control" rows="3"></textarea>
                            <small id="e-scholarship-details-err" class="text-danger"></small>
                        </div>

                        <!-- Requirements -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Requirements <span class="text-danger">*</span></label>
                            <div id="editRequirementsContainer"></div>
                            <button type="button" id="editAddRequirementBtn" class="btn btn-primary btn-sm mt-1"><i class="fas fa-plus"></i> Add Requirement</button>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="e-renewable" name="e-renewable">
                                <label class="form-check-label" for="e-renewable">
                                    Renewable
                                    <small class="text-muted d-block mt-1">(Students can reapply for this scholarship in the next cycle if eligible)</small>
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="e-exclusive" name="e-exclusive">
                                <label class="form-check-label" for="e-exclusive">
                                    Exclusive Application
                                    <small class="text-muted d-block mt-1">(Students cannot apply to any other scholarship once they apply to this one)</small>
                                </label>
                            </div>
                        </div>
                        <!-- Deadline -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                            <input type="date" name="e-scholarship-deadline" id="editScholarshipDeadline" class="form-control">
                            <small id="e-scholarship-deadline-err" class="text-danger"></small>
                        </div>

                        <!-- Amount -->
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                            <input type="text" name="e-scholarship-amount" id="editScholarshipAmount" class="form-control" step="0.01">
                            <small id="e-scholarship-amount-err" class="text-danger"></small>
                        </div>

                        <!-- Sponsor -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sponsor <span class="text-danger">*</span></label>
                            <input type="text" name="e-scholarship-sponsor" id="editScholarshipSponsor" class="form-control">
                            <small id="e-scholarship-sponsor-err" class="text-danger"></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="editScholarship" class="btn btn-success"><i class="fas fa-save me-1"></i> Save Changes</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>