import { createClient } from '@supabase/supabase-js';

// ==========================================
// 1. Inisialisasi Supabase
// ==========================================
// Ganti dengan URL dan API Key dari dashboard Supabase Anda
const supabaseUrl = 'PASTE_URL_SUPABASE_ANDA_DI_SINI';
const supabaseKey = 'PASTE_KEY_SUPABASE_ANDA_DI_SINI';

export const supabase = createClient(supabaseUrl, supabaseKey);

// ==========================================
// 2. Fungsi Mengambil & Menampilkan Data
// ==========================================
export async function loadOrders() {
  const tableBody = document.getElementById('order-table-body');
  
  if (!tableBody) {
    console.error("Elemen dengan ID 'order-table-body' tidak ditemukan.");
    return;
  }

  // Indikator loading
  tableBody.innerHTML = '<tr><td colspan="12" style="text-align: center;">Memuat data dari Supabase...</td></tr>';

  try {
    // Mengambil data dari tabel 'orders', diurutkan dari yang terbaru
    const { data: orders, error } = await supabase
      .from('orders')
      .select('*')
      .order('order_date', { ascending: false });

    if (error) throw error;

    tableBody.innerHTML = ''; // Kosongkan indikator loading

    if (orders.length === 0) {
      tableBody.innerHTML = '<tr><td colspan="12" style="text-align: center;">Belum ada data pesanan.</td></tr>';
      return;
    }

    // Render baris tabel untuk setiap pesanan
    orders.forEach((order, index) => {
      const tr = document.createElement('tr');

      // Format mata uang rupiah
      const formattedPrice = order.total_price 
        ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(order.total_price) 
        : 'Rp 0';
        
      // Format tanggal pesanan
      const formattedOrderDate = order.order_date 
        ? new Date(order.order_date).toLocaleDateString('id-ID') 
        : '-';

      tr.innerHTML = `
        <td>${index + 1}</td>
        <td>${order.order_id || '-'}</td>
        <td>${order.customer_name || '-'}</td>
        <td>${order.phone || '-'}</td>
        <td>${order.service_name || '-'}</td>
        <td>${order.weight_qty || 0} kg</td>
        <td>${formattedPrice}</td>
        <td>${order.pickup_date || '-'}</td>
        <td>${order.pickup_time || '-'}</td>
        <td>${order.address || '-'}</td>
        <td><span style="padding: 4px 8px; border-radius: 4px; background-color: ${order.status === 'Selesai' ? '#d4edda' : '#fff3cd'};">
            ${order.status || 'Pending'}
        </span></td>
        <td>${formattedOrderDate}</td>
      `;
      tableBody.appendChild(tr);
    });

  } catch (error) {
    console.error('Gagal memuat pesanan:', error.message);
    tableBody.innerHTML = `<tr><td colspan="12" style="text-align: center; color: red;">Error: ${error.message}</td></tr>`;
  }
}

// ==========================================
// 3. Fungsi Menambah Data Baru
// ==========================================
/**
 * @param {Object} data - Objek data pesanan dari form
 */
export async function saveOrder(data) {
  try {
    const { data: newOrder, error } = await supabase
      .from('orders')
      .insert([
        {
          order_id: data.order_id,
          customer_name: data.customer_name,
          phone: data.phone,
          service_name: data.service_name,
          weight_qty: data.weight_qty,
          total_price: data.total_price,
          pickup_date: data.pickup_date,
          pickup_time: data.pickup_time,
          address: data.address,
          status: data.status || 'Pending',
          order_date: data.order_date || new Date().toISOString()
        }
      ])
      .select();

    if (error) throw error;

    console.log('Pesanan berhasil disimpan:', newOrder);
    
    return { success: true, data: newOrder };

  } catch (error) {
    console.error('Gagal menyimpan pesanan:', error.message);
    return { success: false, message: error.message };
  }
}

// ==========================================
// Panggil loadOrders saat script pertama kali dimuat
// ==========================================
document.addEventListener('DOMContentLoaded', () => {
  loadOrders();
});