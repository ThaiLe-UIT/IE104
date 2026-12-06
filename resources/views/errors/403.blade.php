@include('errors.layout', [
    'code' => 403,
    'title' => 'Không có quyền truy cập',
    'message' => $exception->getMessage() ?: 'Tài khoản của bạn không được phép xem trang này.',
])
