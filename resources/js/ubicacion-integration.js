
const currentLat = null
const currentLng = null
const currentAddress = null
const registeredLocations = []
const addLocationToList = (location) => {}
const addLocationMarker = (location) => {}
const showNotification = (message, type) => {}

function registerLocation() {
  if (!currentLat || !currentLng) {
    showNotification("Seleccione una ubicación en el mapa", "warning")
    return
  }

  const registerBtn = document.getElementById("registerBtn")
  const loading = document.getElementById("registerLoading")
  const btnText = registerBtn.querySelector("span")

  registerBtn.disabled = true
  loading.style.display = "block"
  btnText.textContent = "Registrando..."

  // Incluir información de detección
  const locationData = {
    latitud: currentLat,
    longitud: currentLng,
    tipo_ubicacion: "gps",
    metodo_deteccion: window.ultimoMetodoDeteccion || "gps_basico",
    precision_km: window.ultimaPrecisionKm || null,
    direccion: currentAddress,
    // Incluir distrito detectado si está disponible
    distrito: window.ultimoDistritoDetectado || null,
    provincia: window.ultimaProvinciaDetectada || null,
    departamento: "HUÁNUCO",
  }

  const routeUrl = window.location.pathname.includes("denuncia-anonima")
    ? '{{ route("denuncia_anonima.ubicacion.guardar") }}'
    : '{{ route("denuncia_sin_reserva.ubicacion.guardar") }}'

  fetch(routeUrl, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": "{{ csrf_token() }}",
      Accept: "application/json",
    },
    body: JSON.stringify(locationData),
  })
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }
      return response.json()
    })
    .then((data) => {
      if (data.success) {
        const newLocation = {
          id: data.ubicacion_id,
          lat: currentLat,
          lng: currentLng,
          address: data.direccion_completa?.direccion || currentAddress,
          distrito: data.direccion_completa?.distrito,
          provincia: data.direccion_completa?.provincia,
          departamento: data.direccion_completa?.departamento,
          timestamp: new Date(),
          tipo_ubicacion: "gps",
          metodo_deteccion: data.validacion?.metodo_deteccion,
          coordenadas_validadas: data.validacion?.coordenadas_validadas,
        }

        registeredLocations.push(newLocation)
        addLocationToList(newLocation)
        addLocationMarker(newLocation)

        document.getElementById("continueBtn").disabled = false

        //según validación
        let mensaje = "Ubicación registrada correctamente"
        if (data.validacion?.coordenadas_validadas === false) {
          mensaje += " (coordenadas fuera del rango típico de Huánuco)"
          showNotification(mensaje, "warning")
        } else {
          showNotification(mensaje, "success")
        }

        // Mostrar información adicional si está disponible
        if (data.validacion?.precision_km) {
          console.log(`Precisión de detección: ${data.validacion.precision_km} km`)
        }
      } else {
        throw new Error(data.message || "Error desconocido")
      }
    })
    .catch((error) => {
      console.error("Error al registrar:", error)
      showNotification("Error al registrar la ubicación: " + error.message, "error")
    })
    .finally(() => {
      setTimeout(() => {
        registerBtn.disabled = false
        loading.style.display = "none"
        btnText.textContent = "Registrar Ubicación"
      }, 1000)
    })
}
//  VARIABLES GLOBALES para almacenar información de detección
window.ultimoMetodoDeteccion = null
window.ultimaPrecisionKm = null
window.ultimoDistritoDetectado = null
window.ultimaProvinciaDetectada = null
