<template>
  <LandingsLayout>
    <!-- Main container for the clinics view -->
    <div class="min-h-screen bg-[#F8F8FF] text-[#121212] py-12 px-6">
      <section class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-center mb-12">Find Nearby Clinics</h2>

        <!-- Search and Filter Section -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
          <input
            v-model="searchQuery"
            type="search"
            placeholder="Search clinics by name or location..."
            class="bg-[#F8F8FF] text-[#121212] p-3 border border-[#121212] rounded-lg w-full md:w-1/2 focus:outline-none focus:ring-2 focus:ring-[#04A699] pl-10"
          />
          <select
            v-model="filterType"
            class="bg-[#F8F8FF] text-[#121212] outline outline-[#121212] p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#04A699]"
          >
            <option value="all">All Types</option>
            <option value="pediatrician">Pediatricians</option>
            <option value="hospital">Hospitals</option>
            <option value="vaccination-center">Vaccination Centers</option>
          </select>
        </div>

        <!-- Map Section -->
        <div class="bg-gray-200 rounded-lg overflow-hidden h-[500px] relative">
          <div ref="mapContainer" class="w-full h-full"></div>
          <div
            v-if="selectedClinic"
            class="absolute top-4 right-4 bg-[#F8F8FF] p-6 rounded-lg max-w-sm w-full"
          >
            <button
              @click="selectedClinic = null"
              class="absolute top-2 right-2 text-[#121212] hover:text-[#04A699]"
            >
              &times;
            </button>
            <h3 class="text-2xl font-bold mb-4">{{ selectedClinic.name }}</h3>
            <p class="text-lg mb-2"><strong>Address:</strong> {{ selectedClinic.vicinity || selectedClinic.address }}</p>
            <p v-if="selectedClinic.phone" class="text-lg mb-2"><strong>Phone:</strong> {{ selectedClinic.phone }}</p>
            <p v-if="selectedClinic.rating" class="text-lg mb-2"><strong>Rating:</strong> {{ selectedClinic.rating }} / 5</p>
            <p v-if="selectedClinic.opening_hours" class="text-lg mb-2"><strong>Status:</strong> {{ selectedClinic.opening_hours.open_now ? 'Open Now' : 'Closed' }}</p>
          </div>
        </div>

        <!-- Clinics List Section -->
        <div class="mt-8">
          <h3 class="text-2xl font-bold mb-6">Clinics Near You</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div
              v-for="clinic in filteredClinics"
              :key="clinic.id"
              class="bg-[#038C7F] text-white p-6 rounded-lg hover:bg-[#038275] transition duration-300 cursor-pointer"
              @click="selectedClinic = clinic"
            >
              <h4 class="text-xl font-semibold mb-2">{{ clinic.name }}</h4>
              <p>{{ clinic.vicinity || clinic.address }}</p>
              <p v-if="clinic.phone">{{ clinic.phone }}</p>
            </div>
          </div>
        </div>
      </section>
    </div>
  </LandingsLayout>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import LandingsLayout from '@/components/landing/landingsLayout.vue';

// Reactive state
const searchQuery = ref('');
const filterType = ref('all');
const selectedClinic = ref(null);
const clinics = ref([]);
const mapContainer = ref(null);
const map = ref(null);
const placesService = ref(null);
const markers = ref([]);

// --- Google Maps API ---

/**
 * Loads the Google Maps script dynamically.
 */
function loadGoogleMapsScript() {
  return new Promise((resolve) => {
    if (window.google && window.google.maps) {
      resolve();
      return;
    }
    const apiKey = 'GOOGLE_MAPS_API_KEY'; // NB :replace with actual API key
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places`;
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
    script.onload = () => resolve();
  });
}

/**
 * Initializes the map and the Places service.
 */
function initMap(center) {
  map.value = new window.google.maps.Map(mapContainer.value, {
    center: center,
    zoom: 12,
    mapId: 'MOMENTUM_MAP_ID' // Optional: For custom map styling
  });
  placesService.value = new window.google.maps.places.PlacesService(map.value);
  searchNearbyClinics(center);
}

/**
 * Searches for nearby clinics using the Places API.
 */
function searchNearbyClinics(location) {
  const request = {
    location: location,
    radius: '5000', // 5km radius
    type: ['hospital', 'doctor', 'health'],
    keyword: getKeywordForFilter()
  };

  placesService.value.nearbySearch(request, (results, status) => {
    if (status === window.google.maps.places.PlacesServiceStatus.OK) {
      clinics.value = results;
      updateMarkers();
    } else {
      console.error('Places service failed with status:', status);
      clinics.value = []; // Clear clinics on error
    }
  });
}

/**
 * Clears existing markers and adds new ones for the current clinics.
 */
function updateMarkers() {
  // Clear old markers
  markers.value.forEach(marker => marker.setMap(null));
  markers.value = [];

  // Add new markers
  filteredClinics.value.forEach(clinic => {
    const marker = new window.google.maps.Marker({
      position: clinic.geometry.location,
      map: map.value,
      title: clinic.name,
    });
    marker.addListener('click', () => {
      selectedClinic.value = clinic;
      map.value.panTo(clinic.geometry.location);
    });
    markers.value.push(marker);
  });
}

function getKeywordForFilter() {
    if (filterType.value === 'pediatrician') return 'pediatrician';
    if (filterType.value === 'vaccination-center') return 'vaccination center';
    return 'clinic hospital';
}

// --- Computed & Watchers ---

const filteredClinics = computed(() => {
  return clinics.value.filter(clinic => {
    const name = clinic.name || '';
    const address = clinic.vicinity || '';
    return name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
           address.toLowerCase().includes(searchQuery.value.toLowerCase());
  });
});

watch([searchQuery, filterType], () => {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            const userLocation = { lat: position.coords.latitude, lng: position.coords.longitude };
            searchNearbyClinics(userLocation);
        });
    }
});

watch(filteredClinics, updateMarkers);

// --- Lifecycle Hooks ---

onMounted(async () => {
  await loadGoogleMapsScript();
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const userLocation = {
          lat: position.coords.latitude,
          lng: position.coords.longitude,
        };
        initMap(userLocation);
      },
      () => {
        // Default location if geolocation fails or is denied
        initMap({ lat: -37.816279, lng: 144.953735 });
      }
    );
  } else {
    // Default location if browser doesn't support geolocation
    initMap({ lat: -37.816279, lng: 144.953735 });
  }
});
</script>