<div class="fm-repeat-item">
    <button type="button" class="btn btn-sm btn-outline-danger fm-remove" aria-label="Xoá"><i class="fa-solid fa-xmark"></i></button>
    <div class="row g-2">
        <div class="col-md-6"><input class="form-control" name="educations[{{ $i }}][school]" placeholder="Trường" aria-label="Trường" value="{{ $row['school'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="educations[{{ $i }}][major]" placeholder="Chuyên ngành" aria-label="Chuyên ngành" value="{{ $row['major'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="educations[{{ $i }}][start]" placeholder="Từ (VD: 2022)" aria-label="Từ năm" value="{{ $row['start'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="educations[{{ $i }}][end]" placeholder="Đến (VD: 2026)" aria-label="Đến năm" value="{{ $row['end'] ?? '' }}"></div>
    </div>
</div>
