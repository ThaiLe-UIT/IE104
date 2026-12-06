<div class="fm-repeat-item">
    <button type="button" class="btn btn-sm btn-outline-danger fm-remove" aria-label="Xoá"><i class="fa-solid fa-xmark"></i></button>
    <div class="row g-2">
        <div class="col-md-6"><input class="form-control" name="experiences[{{ $i }}][company]" placeholder="Công ty / Dự án" aria-label="Công ty" value="{{ $row['company'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="experiences[{{ $i }}][position]" placeholder="Vị trí" aria-label="Vị trí" value="{{ $row['position'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="experiences[{{ $i }}][start]" placeholder="Từ (VD: 06/2025)" aria-label="Từ" value="{{ $row['start'] ?? '' }}"></div>
        <div class="col-md-6"><input class="form-control" name="experiences[{{ $i }}][end]" placeholder="Đến (VD: Hiện tại)" aria-label="Đến" value="{{ $row['end'] ?? '' }}"></div>
        <div class="col-12"><textarea class="form-control" name="experiences[{{ $i }}][description]" rows="2" placeholder="Mô tả công việc, thành tích" aria-label="Mô tả">{{ $row['description'] ?? '' }}</textarea></div>
    </div>
</div>
