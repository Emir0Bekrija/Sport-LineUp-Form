const bannedLastNames = ["Smith", "Johnson", "Brown"];
const input = document.querySelector(".addPlayer");
const addButton = document.querySelector(".addPlayerButton");
const message = document.querySelector(".message-player");
let availablePlayers = [];
let lineupPlayers = [];
const MAX_PLAYERS = 3;
let sport_id = 0;

$(document).ready(function () {
  $.ajax({
    url: "http://localhost/SUNRAY/backend/sunray/sports",
    method: "GET",
    dataType: "json",
    success: function (sports) {
      const $select = $("#sportSelect");

      sports.forEach((sport) => {
        $select.append(
          `<option value="${sport.idsport}">${sport.sport}</option>`
        );
      });
    },
    error: function (xhr, status, error) {
      console.error("Failed to load sports:", error);
    },
  });

  $("#sportSelect").on("change", function () {
    const selectedValue = $(this).val();
    sport_id = selectedValue;

    if (selectedValue === "All") {
      // Fetch ALL players
      fetchPlayers();
    } else {
      // Fetch players for a specific sport ID
      fetchPlayersBySport(selectedValue);
    }
  });
});

function isPrime(num) {
  if (num <= 1) return false;
  if (num === 2) return true;
  if (num % 2 === 0) return false;

  for (let i = 3; i <= Math.sqrt(num); i += 2) {
    if (num % i === 0) return false;
  }
  return true;
}

$(document).ready(function () {
  $.ajax({
    url: "http://localhost/SUNRAY/backend/sunray/top10_players",
    method: "GET",
    dataType: "json",
    success: function (players) {
      console.log("Top Players fetched:", players);

      const $tbody = $("#topPlayersTable tbody");
      $tbody.empty();

      players.forEach((player, index) => {
        const fullName = `${player.firstName} ${player.lastName}`;

        // remove spaces and count length
        const nameLength = fullName.replace(/\s+/g, "").length;

        const highlightStyle = isPrime(nameLength)
          ? 'style="font-weight: bold; color: blue;"'
          : "";

        const row = `
    <tr>
      <td>${index + 1}</td>
      <td ${highlightStyle}>${fullName}</td>
      <td>${player.timesSelected}</td>
    </tr>
  `;

        $tbody.append(row);
      });
    },
    error: function (xhr, status, error) {
      console.error("Failed to load top players:", error);
    },
  });
});

function fetchPlayers() {
  $.ajax({
    url: "http://localhost/SUNRAY/backend/sunray/players",
    method: "GET",
    dataType: "json",
    success: function (players) {
      console.log("Players fetched:", players);
      availablePlayers = players;
      const $select = $("#playerSelect");
      $select.empty(); // Clear existing options
      players.forEach((player) => {
        $select.append(
          `<option value="${player.idplayers}">${player.name}</option>`
        );
      });
    },
    error: function (xhr, status, error) {
      console.error("Failed to fetch players:", error);
    },
  });
}

fetchPlayers();

function fetchPlayersBySport(sportId) {
  // If a specific sport is selected, filter

  $.ajax({
    url: "http://localhost/SUNRAY/backend/sunray/players_by_sport/" + sportId,
    method: "GET",
    dataType: "json",
    success: function (players) {
      console.log("Players fetched:", players);
      availablePlayers = players;
      const $select = $("#playerSelect");
      $select.empty(); // Clear existing options
      players.forEach((player) => {
        $select.append(
          `<option value="${player.idplayers}">${player.name}</option>`
        );
      });
    },
    error: function (xhr, status, error) {
      console.error("Failed to load players:", error);
    },
  });
}

let debounceTimer = null;

// Disable button initially
addButton.disabled = true;

input.addEventListener("input", () => {
  clearTimeout(debounceTimer);

  debounceTimer = setTimeout(() => {
    const value = input.value.trim();

    // Only letters + exactly two words
    const isValid = /^[A-Za-z]+ [A-Za-z]+$/.test(value);

    if (value === "") {
      addButton.disabled = true;
      message.style.visibility = "hidden";
      return;
    }

    if (isValid) {
      addButton.disabled = false;
      message.style.visibility = "hidden";
    } else {
      addButton.disabled = true;
      message.style.visibility = "visible";
    }
  }, 3000);
});

document
  .getElementsByClassName("addPlayerButton")[0]
  .addEventListener("click", function () {
    const inputField = document.querySelector(".add-player input");
    const fullName = inputField.value.trim();
    firstName = fullName.split(" ")[0];
    lastName = fullName.split(" ")[1];
    console.log("First Name:", firstName);
    console.log("Last Name:", lastName);
    if (bannedLastNames.includes(lastName)) {
      console.log(
        "Some players have banned last names and cannot be added to the lineup."
      );
      alert(
        "Some players have banned last names and cannot be added to the lineup."
      );
      return;
    } else {
      $.ajax({
        url: "http://localhost/SUNRAY/backend/sunray/add_player",
        method: "POST",
        contentType: "application/json",
        data: JSON.stringify({ firstName: firstName, lastName: lastName }),
        success: function (response) {
          console.log("Player added successfully:", response);
          fetchPlayers();
          inputField.value = "";
        },
        error: function (xhr, status, error) {
          console.error("Failed to add player:", error);
        },
      });
    }
  });

$("#playerSelect").on("change", function () {
  const playerId = $(this).val();
  lineupPlayers.push(playerId);
  if (!playerId) return;

  const player = availablePlayers.find((p) => p.idplayers == playerId);

  if (!player) return;

  $("#selectedPlayersBox").append(`
    <span class="player-item" value="${player.idplayers}">${player.name}</span>
  `);
});

function input_lineup_players() {
  console.log(
    "Lineup Players:",
    lineupPlayers[0],
    lineupPlayers[1],
    lineupPlayers[2],
    sport_id
  );

  $.ajax({
    url: "http://localhost/SUNRAY/backend/sunray/add_lineup",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      player_1: lineupPlayers[0],
      player_2: lineupPlayers[1],
      player_3: lineupPlayers[2],
      sport: sport_id,
    }),
    success: function (response) {
      console.log("Lineup added successfully:", response);
      lineupPlayers = [];
      $("#selectedPlayersBox").empty();
    },
    error: function (xhr, status, error) {
      console.error("Failed to add player:", error);
    },
  });
}

$(".submit").on("click", function () {
  // Safety check
  if (lineupPlayers.length < MAX_PLAYERS) {
    alert("You need at least 3 players to submit a lineup.");
    return;
  }

  input_lineup_players();
});
