<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stimmrechtsvollmacht – FSC Godewind Wustrow e.V.</title>
</head>
<body style="background: #f1f5f9; margin: 0; padding: 1.5rem 1rem; font-family: system-ui, -apple-system, sans-serif; color: #1e293b;">

<section id="fscg-vollmacht" style="max-width: 820px; margin: 0 auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 1.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
  <h2 style="margin-top: 0; color: #0f3d68; border-bottom: 2px solid #0f3d68; padding-bottom: 0.5rem;">
    Weisungsgebundene Stimmrechtsvollmacht (Mitgliederversammlung)
  </h2>
  <p style="font-size: 0.95rem; line-height: 1.5; background: #f8fafc; padding: 0.85rem 1rem; border-left: 4px solid #0f3d68; border-radius: 4px;">
    <strong>Hinweis gemäß Geschäftsordnung:</strong> Eine Stimmrechtsvollmacht können ausschließlich <strong>Vollmitglieder sowie stimmberechtigte Familienmitglieder</strong> erteilen. Bevollmächtigt werden können ausschließlich <strong>Vollmitglieder, die nicht Mitglied des Vorstands sind</strong>, sowie vertretungsberechtigte Familienmitglieder. Es wird <strong>keine Generalvollmacht</strong> erteilt – die Stimmabgabe erfolgt ausschließlich gemäß den unten festgelegten Einzelweisungen.
  </p>

  <form id="vollmachtForm" novalidate>
    <!-- Unsichtbares Spam-Schutzfeld -->
    <input type="text" id="website_trap" name="website_trap" style="display:none;" tabindex="-1" autocomplete="off">

    <!-- 1. Vollmachtgeber -->
    <fieldset style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 1rem 1.25rem; margin-bottom: 1.25rem;">
      <legend style="font-weight: 700; color: #0f3d68; padding: 0 0.4rem;">1. Vollmachtgeber (vertretenes Mitglied)</legend>
      <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; align-items: start; margin-bottom: 0.85rem;">
        <div>
          <label for="geberNr" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem;">Mitgliedsnummer *</label>
          <input type="text" id="geberNr" required placeholder="z. B. 1042"
                 style="width: 100%; padding: 0.55rem; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box;">
          <small id="geberStatus" style="display: block; margin-top: 0.3rem; font-weight: 600;"></small>
        </div>
        <div>
          <label for="geberName" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem;">Vor- und Nachname *</label>
          <input type="text" id="geberName" required placeholder="Vorname Nachname"
                 style="width: 100%; padding: 0.55rem; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box;">
        </div>
      </div>
      <div>
        <label for="geberMail" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem;">Ihre E-Mail-Adresse (für Kopie &amp; Bestätigung) *</label>
        <input type="email" id="geberMail" required placeholder="ihre.adresse@beispiel.de"
               style="width: 100%; padding: 0.55rem; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box;">
      </div>
    </fieldset>

    <!-- 2. Bevollmächtigter -->
    <fieldset style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 1rem 1.25rem; margin-bottom: 1.25rem;">
      <legend style="font-weight: 700; color: #0f3d68; padding: 0 0.4rem;">2. Bevollmächtigter Vertreter (kein Vorstandsmitglied)</legend>
      <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; align-items: start;">
        <div>
          <label for="nehmerNr" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem;">Mitgliedsnummer *</label>
          <input type="text" id="nehmerNr" required placeholder="z. B. 1088"
                 style="width: 100%; padding: 0.55rem; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box;">
          <small id="nehmerStatus" style="display: block; margin-top: 0.3rem; font-weight: 600;"></small>
        </div>
        <div>
          <label for="nehmerName" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.3rem;">Vor- und Nachname *</label>
          <input type="text" id="nehmerName" required placeholder="Vorname Nachname"
                 style="width: 100%; padding: 0.55rem; border: 1px solid #94a3b8; border-radius: 4px; box-sizing: border-box;">
        </div>
      </div>
    </fieldset>

    <!-- 3. Einzelweisungen zu den Tagesordnungspunkten -->
    <fieldset style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 1rem 1.25rem; margin-bottom: 1.25rem;">
      <legend style="font-weight: 700; color: #0f3d68; padding: 0 0.4rem;">
        3. Einzelweisungen zur Mitgliederversammlung am <span id="mvDatumLabel"></span>
      </legend>
      <p style="font-size: 0.88rem; color: #475569; margin-top: 0;">
        Bitte legen Sie für jeden Abstimmungspunkt fest, wie Ihr Vertreter abstimmen soll. Bei Punkten ohne Markierung („Keine Stimme“) nimmt Ihr Vertreter für Sie nicht an der Abstimmung teil.
      </p>
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; font-size: 0.92rem;">
          <thead>
            <tr style="background: #0f3d68; color: #ffffff; text-align: left;">
              <th style="padding: 0.6rem; width: 12%;">TOP</th>
              <th style="padding: 0.6rem; width: 44%;">Abstimmungsgegenstand</th>
              <th style="padding: 0.6rem; text-align: center; width: 10%;">Ja</th>
              <th style="padding: 0.6rem; text-align: center; width: 10%;">Nein</th>
              <th style="padding: 0.6rem; text-align: center; width: 12%;">Enthaltung</th>
              <th style="padding: 0.6rem; text-align: center; width: 12%;">Keine Stimme</th>
            </tr>
          </thead>
          <tbody id="topTableBody"></tbody>
        </table>
      </div>
    </fieldset>

    <!-- 4. Bestätigung -->
    <div style="margin-bottom: 1.25rem; font-size: 0.9rem;">
      <label style="display: flex; gap: 0.6rem; align-items: flex-start; cursor: pointer;">
        <input type="checkbox" id="erklaerungCheck" required style="margin-top: 0.25rem;">
        <span>
          Ich versichere, dass ich als Vollmitglied oder stimmberechtigtes Familienmitglied des FSC Godewind im TSV Wustrow e.V. stimmberechtigt bin und diese weisungsgebundene Vollmacht persönlich erteile. Untervollmachten sind ausgeschlossen.
        </span>
      </label>
    </div>

    <div id="formMeldung" style="display: none; padding: 0.85rem 1rem; border-radius: 6px; margin-bottom: 1rem; font-weight: 600;"></div>

    <button type="submit" id="submitBtn" style="background: #0f3d68; color: #ffffff; border: none; padding: 0.75rem 1.4rem; font-size: 1rem; font-weight: 600; border-radius: 6px; cursor: pointer;">
      Vollmacht verbindlich an den Vorstand senden
    </button>
  </form>
</section>

<!-- Lädt die anonymisierten Mitgliedsnummern-Hashes aus dem Hauptverzeichnis -->
<script src="mitglieder-hashes.js"></script>
<script>
(function() {
  // =========================================================================
  // KONFIGURATION VOR JEDER MITGLIEDERVERSAMMLUNG
  // =========================================================================
  const MV_DATUM = "28.03.2027";

  const TAGESORDNUNGSPUNKTE = [
    { top: "TOP 4", titel: "Genehmigung des Protokolls der letzten Mitgliederversammlung" },
    { top: "TOP 6", titel: "Entlastung des Vorstandes für das Geschäftsjahr 2026" },
    { top: "TOP 7", titel: "Genehmigung des Haushaltsplanes 2027" },
    { top: "TOP 8", titel: "Wahl des 1. Vorsitzenden" },
    { top: "TOP 9", titel: "Beschlussfassung über vorliegende Anträge" }
  ];

  // =========================================================================
  // INITIALISIERUNG & VALIDIERUNG
  // =========================================================================
  document.getElementById("mvDatumLabel").textContent = MV_DATUM;
  const tbody = document.getElementById("topTableBody");
  const hashTabelle = (typeof MITGLIEDER_HASHES !== "undefined") ? MITGLIEDER_HASHES : {};

  TAGESORDNUNGSPUNKTE.forEach((item, idx) => {
    const tr = document.createElement("tr");
    tr.style.borderBottom = "1px solid #e2e8f0";
    tr.style.background = idx % 2 === 1 ? "#f8fafc" : "#ffffff";
    tr.innerHTML = `
      <td style="padding: 0.6rem; font-weight: 700;">${item.top}</td>
      <td style="padding: 0.6rem;">${item.titel}</td>
      <td style="padding: 0.6rem; text-align: center;"><input type="radio" name="top_${idx}" value="JA"></td>
      <td style="padding: 0.6rem; text-align: center;"><input type="radio" name="top_${idx}" value="NEIN"></td>
      <td style="padding: 0.6rem; text-align: center;"><input type="radio" name="top_${idx}" value="ENTHALTUNG"></td>
      <td style="padding: 0.6rem; text-align: center;"><input type="radio" name="top_${idx}" value="KEINE STIMME" checked></td>
    `;
    tbody.appendChild(tr);
  });

  async function sha256(text) {
    const data = new TextEncoder().encode(text.trim());
    const hashBuffer = await crypto.subtle.digest("SHA-256", data);
    return Array.from(new Uint8Array(hashBuffer)).map(b => b.toString(16).padStart(2, "0")).join("");
  }

  async function pruefeMitglied(nrInput, statusEl, istBevollmaechtigter) {
    const nr = nrInput.value.trim();
    if (!nr) {
      statusEl.textContent = "";
      return null;
    }
    const hash = await sha256(nr);
    const rolle = hashTabelle[hash];

    if (!rolle) {
      statusEl.style.color = "#b91c1c";
      statusEl.textContent = "✗ Mitgliedsnummer nicht gefunden oder nicht stimmberechtigt.";
      return false;
    }
    if (!istBevollmaechtigter) {
      if (rolle === "vollmitglied" || rolle === "familienmitglied" || rolle === "vorstand") {
        statusEl.style.color = "#15803d";
        statusEl.textContent = "✓ Stimmberechtigtes Mitglied bestätigt.";
        return true;
      }
      statusEl.style.color = "#b91c1c";
      statusEl.textContent = "✗ Nicht stimmberechtigt (nur Voll- und Familienmitglieder).";
      return false;
    } else {
      if (rolle === "vorstand") {
        statusEl.style.color = "#b91c1c";
        statusEl.textContent = "✗ Unzulässig: Vorstandsmitglieder dürfen keine Vollmacht annehmen.";
        return false;
      }
      if (rolle === "vollmitglied" || rolle === "familienmitglied") {
        statusEl.style.color = "#15803d";
        statusEl.textContent = "✓ Zulässiger Vertreter bestätigt.";
        return true;
      }
      statusEl.style.color = "#b91c1c";
      statusEl.textContent = "✗ Vertreter ist nicht stimmberechtigt.";
      return false;
    }
  }

  const geberNr = document.getElementById("geberNr");
  const nehmerNr = document.getElementById("nehmerNr");
  const geberStatus = document.getElementById("geberStatus");
  const nehmerStatus = document.getElementById("nehmerStatus");

  geberNr.addEventListener("blur", () => pruefeMitglied(geberNr, geberStatus, false));
  nehmerNr.addEventListener("blur", () => pruefeMitglied(nehmerNr, nehmerStatus, true));

  document.getElementById("vollmachtForm").addEventListener("submit", async function(e) {
    e.preventDefault();
    const meldung = document.getElementById("formMeldung");
    const submitBtn = document.getElementById("submitBtn");

    const okGeber = await pruefeMitglied(geberNr, geberStatus, false);
    const okNehmer = await pruefeMitglied(nehmerNr, nehmerStatus, true);
    const geberName = document.getElementById("geberName").value.trim();
    const geberMail = document.getElementById("geberMail").value.trim();
    const nehmerName = document.getElementById("nehmerName").value.trim();
    const erklaerung = document.getElementById("erklaerungCheck").checked;

    if (!okGeber || !okNehmer || !geberName || !geberMail || !nehmerName || !erklaerung) {
      meldung.style.display = "block";
      meldung.style.background = "#fee2e2";
      meldung.style.color = "#991b1b";
      meldung.textContent = "Bitte korrigieren Sie die rot markierten Angaben und füllen Sie alle Pflichtfelder aus.";
      return;
    }

    if (geberNr.value.trim() === nehmerNr.value.trim()) {
      meldung.style.display = "block";
      meldung.style.background = "#fee2e2";
      meldung.style.color = "#991b1b";
      meldung.textContent = "Vollmachtgeber und Bevollmächtigter dürfen nicht dieselbe Person sein.";
      return;
    }

    const weisungen = TAGESORDNUNGSPUNKTE.map((item, idx) => ({
      top: item.top,
      titel: item.titel,
      wahl: document.querySelector(`input[name="top_${idx}"]:checked`).value
    }));

    submitBtn.disabled = true;
    submitBtn.textContent = "Wird gesendet …";

    try {
      const response = await fetch("send-vollmacht.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          website_trap: document.getElementById("website_trap").value,
          mvDatum: MV_DATUM,
          geberNr: geberNr.value.trim(),
          geberName,
          geberMail,
          nehmerNr: nehmerNr.value.trim(),
          nehmerName,
          weisungen
        })
      });

      const result = await response.json();
      meldung.style.display = "block";

      if (response.ok && result.ok) {
        meldung.style.background = "#dcfce7";
        meldung.style.color = "#166534";
        meldung.textContent = "✓ " + result.msg;
        document.getElementById("vollmachtForm").reset();
        geberStatus.textContent = "";
        nehmerStatus.textContent = "";
      } else {
        meldung.style.background = "#fee2e2";
        meldung.style.color = "#991b1b";
        meldung.textContent = "✗ " + (result.msg || "Fehler beim Versenden.");
      }
    } catch (err) {
      meldung.style.display = "block";
      meldung.style.background = "#fee2e2";
      meldung.style.color = "#991b1b";
      meldung.textContent = "✗ Verbindungsfehler zum Server. Bitte versuchen Sie es erneut.";
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = "Vollmacht verbindlich an den Vorstand senden";
    }
  });
})();
</script>
</body>
</html>
