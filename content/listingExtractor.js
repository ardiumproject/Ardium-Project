(() => {
  const PRICE_PATTERN = /(?:₺|TL|TRY)\s?[\d.,]+|[\d.,]+\s?(?:₺|TL|TRY)/i;
  const CARD_SELECTORS = [
    '[data-testid*="listing"]',
    '[data-test*="listing"]',
    '[class*="listing"]',
    '[class*="classified"]',
    'article',
    'li',
    'tr'
  ];

  const cleanText = (value) => (value || '').replace(/\s+/g, ' ').trim();

  const absoluteUrl = (value) => {
    try {
      return value ? new URL(value, window.location.href).href : '';
    } catch (_) {
      return value || '';
    }
  };

  const findPrice = (root) => {
    const explicitPrice = root.querySelector('[class*="price"], [data-testid*="price"], [data-test*="price"]');
    const explicitText = cleanText(explicitPrice?.textContent);
    if (PRICE_PATTERN.test(explicitText)) return explicitText;

    const match = cleanText(root.textContent).match(PRICE_PATTERN);
    return match ? match[0] : '';
  };

  const findTitle = (root, link) => {
    const explicitTitle = root.querySelector('h1, h2, h3, [class*="title"], [data-testid*="title"], [data-test*="title"]');
    return cleanText(explicitTitle?.textContent || link?.getAttribute('title') || link?.textContent);
  };

  const findDescription = (root, title, price) => {
    const explicitDescription = root.querySelector('[class*="description"], [class*="summary"], [data-testid*="description"], [data-test*="description"]');
    if (explicitDescription) return cleanText(explicitDescription.textContent);

    const text = cleanText(root.textContent);
    return cleanText(text.replace(title, '').replace(price, '')).slice(0, 500);
  };

  const findImage = (root) => {
    const image = root.querySelector('img');
    return absoluteUrl(image?.currentSrc || image?.src || image?.getAttribute('data-src') || image?.getAttribute('data-original'));
  };

  const looksLikeListing = (item) => {
    if (!item.title || !item.url) return false;
    if (item.title.length < 3) return false;
    return Boolean(item.price || item.image || item.description);
  };

  const uniqueByUrlAndTitle = (items) => {
    const seen = new Set();
    return items.filter((item) => {
      const key = `${item.url}::${item.title}`;
      if (seen.has(key)) return false;
      seen.add(key);
      return true;
    });
  };

  const extractListings = () => {
    const cards = CARD_SELECTORS.flatMap((selector) => Array.from(document.querySelectorAll(selector)));
    const listings = cards.map((card) => {
      const link = card.querySelector('a[href]');
      const title = findTitle(card, link);
      const price = findPrice(card);

      return {
        title,
        price,
        description: findDescription(card, title, price),
        image: findImage(card),
        url: absoluteUrl(link?.getAttribute('href')),
        source: window.location.hostname,
        capturedAt: new Date().toISOString()
      };
    }).filter(looksLikeListing);

    return uniqueByUrlAndTitle(listings);
  };

  browser.runtime.onMessage.addListener((message) => {
    if (message?.type !== 'FM_EXTRACT_LISTINGS') return undefined;
    return Promise.resolve({ listings: extractListings(), pageUrl: window.location.href });
  });
})();
