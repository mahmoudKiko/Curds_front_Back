// composables/useLogout.ts
export async function useLogout() {
  try {
    const response = await fetch('http://192.168.100.150/delemar/logout.php', {
      method: 'POST',
      credentials: 'include', // لإرسال الكوكيز
      headers: {
        'Content-Type': 'application/json'
      }
    });

    const data = await response.json();

    if (!response.ok) throw new Error(data.message || 'فشل تسجيل الخروج');

    return {
      success: true,
      message: data.message
    };
  } catch (error) {
    return {
      success: false,
      message: error.message
    };
  }
}
