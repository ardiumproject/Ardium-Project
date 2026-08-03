const STORAGE_KEY = 'fmListings';

const elements = {
  collect: document.querySelector('#collect'),
  downloadJson: document.querySelector('#downloadJson'),
  downloadCsv: document.querySelector('#downloadCsv'),
  clear: document.querySelector('#clear'),
  status: document.querySelector('#status'),
  count: document.querySelector('#count'),
  results: document.querySelector('#results')
};

const setStatus = (message) => {
  elements.status.textContent = message;
};

const getStoredListings = async () => {
  const data = await browser.storage.local.get(STORAGE_KEY);
  return data[STORAGE_KEY] || [];
};

const saveListings = async (listings) => {
  await browser.storage.local.set({ [STORAGE_KEY]: listings });
};

const mergeListings = (current, incoming) => {
  const byKey = new Map();
  [...current, ...incoming].forEach((item) => {
    byKey.set(`${item.url}::${item.title}`, item);
  });
  return Array.from(byKey.values());
};

const render = async () => {
  const listings = await getStoredListings();
  elements.count.textContent = listings.length;
  elements.results.textContent = '';

  listings.slice().reverse().slice(0, 25).forEach((item) => {
    const li = document.createElement('li');
    li.innerHTML = `
      <div class="item-title"></div>
      <div class="item-price"></div>
      <a target="_blank" rel="noreferrer">İlana git</a>
    `;
    li.querySelector('.item-title').textContent = item.title || 'Başlıksız ilan';
    li.querySelector('.item-price').textContent = item.price || 'Fiyat bulunamadı';
    li.querySelector('a').href = item.url;
    elements.results.appendChild(li);
  });
};

const activeTab = async () => {
  const tabs = await browser.tabs.query({ active: true, currentWindow: true });
  return tabs[0];
};

const collectListings = async () => {
  setStatus('İlanlar okunuyor...');
  const tab = await activeTab();
  const response = await browser.tabs.sendMessage(tab.id, { type: 'FM_EXTRACT_LISTINGS' });
  const current = await getStoredListings();
  const merged = mergeListings(current, response.listings || []);
  await saveListings(merged);
  await render();
  setStatus(`${(response.listings || []).length} ilan bulundu, toplam ${merged.length} kayıt var.`);
};

const download = (filename, mimeType, content) => {
  const url = URL.createObjectURL(new Blob([content], { type: mimeType }));
  browser.downloads.download({ url, filename, saveAs: true });
};

const escapeCsv = (value) => `"${String(value || '').replaceAll('"', '""')}"`;

const downloadJson = async () => {
  const listings = await getStoredListings();
  download('firsat-merkezim-ilanlar.json', 'application/json', JSON.stringify(listings, null, 2));
};

const downloadCsv = async () => {
  const listings = await getStoredListings();
  const headers = ['title', 'price', 'description', 'image', 'url', 'source', 'capturedAt'];
  const rows = listings.map((item) => headers.map((key) => escapeCsv(item[key])).join(','));
  download('firsat-merkezim-ilanlar.csv', 'text/csv', [headers.join(','), ...rows].join('\n'));
};

const clearListings = async () => {
  await saveListings([]);
  await render();
  setStatus('Kayıtlar temizlendi.');
};

elements.collect.addEventListener('click', collectListings);
elements.downloadJson.addEventListener('click', downloadJson);
elements.downloadCsv.addEventListener('click', downloadCsv);
elements.clear.addEventListener('click', clearListings);

render();
