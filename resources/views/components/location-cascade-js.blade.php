<script>
const TR_CITIES = [
    'Adana','Adıyaman','Afyonkarahisar','Ağrı','Aksaray','Amasya','Ankara','Antalya',
    'Ardahan','Artvin','Aydın','Balıkesir','Bartın','Batman','Bayburt','Bilecik',
    'Bingöl','Bitlis','Bolu','Burdur','Bursa','Çanakkale','Çankırı','Çorum',
    'Denizli','Diyarbakır','Düzce','Edirne','Elazığ','Erzincan','Erzurum',
    'Eskişehir','Gaziantep','Giresun','Gümüşhane','Hakkari','Hatay','Iğdır',
    'Isparta','İstanbul','İzmir','Kahramanmaraş','Karabük','Karaman','Kars',
    'Kastamonu','Kayseri','Kilis','Kırıkkale','Kırklareli','Kırşehir','Kocaeli',
    'Konya','Kütahya','Malatya','Manisa','Mardin','Mersin','Muğla','Muş',
    'Nevşehir','Niğde','Ordu','Osmaniye','Rize','Sakarya','Samsun','Siirt',
    'Sinop','Sivas','Şanlıurfa','Şırnak','Tekirdağ','Tokat','Trabzon','Tunceli',
    'Uşak','Van','Yalova','Yozgat','Zonguldak'
];

function onLocationCountryChange(prefix) {
    const countrySelect = document.getElementById('country-select');
    const country = countrySelect ? countrySelect.value : '';
    const trSelect   = document.getElementById('city-tr-select-' + prefix);
    const textInput  = document.getElementById('city-text-' + prefix);
    const cityHidden = document.getElementById('city-hidden-' + prefix);
    const districtRow = document.getElementById('district-row-' + prefix);
    const cityLabel  = document.getElementById('city-label-' + prefix);

    if (!trSelect || !textInput) return;

    const currentCity = cityHidden ? cityHidden.value : '';

    if (country === 'Türkiye') {
        // Populate options once
        if (trSelect.options.length <= 1) {
            TR_CITIES.forEach(function(city) {
                const opt = document.createElement('option');
                opt.value = city;
                opt.textContent = city;
                if (city === currentCity) opt.selected = true;
                trSelect.appendChild(opt);
            });
        } else if (currentCity) {
            // Try to select existing value
            for (let i = 0; i < trSelect.options.length; i++) {
                if (trSelect.options[i].value === currentCity) {
                    trSelect.selectedIndex = i;
                    break;
                }
            }
        }
        trSelect.classList.remove('hidden');
        textInput.classList.add('hidden');
        if (districtRow) districtRow.classList.remove('hidden');
        if (cityLabel) cityLabel.textContent = 'İl';
        // Sync select change to hidden
        trSelect.onchange = function() {
            if (cityHidden) cityHidden.value = this.value;
        };
        if (cityHidden && trSelect.value) cityHidden.value = trSelect.value;
    } else {
        trSelect.classList.add('hidden');
        textInput.classList.remove('hidden');
        if (districtRow) districtRow.classList.add('hidden');
        if (cityLabel) cityLabel.textContent = 'Şehir';
        if (cityHidden) cityHidden.value = textInput.value;
    }
}
</script>
