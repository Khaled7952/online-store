// التايمر الأساسي (ديسكتوب)
function startCountdown() {
  const now = new Date();
  const endOfDay = new Date();
  endOfDay.setHours(23, 59, 59, 999);

  const diff = endOfDay - now;
  if (diff <= 0) {
    $("#day, #hour, #minute, #second").text("0");
    return;
  }

  const totalSeconds = Math.floor(diff / 1000);
  const hours = Math.floor((totalSeconds % 86400) / 3600);
  const minutes = Math.floor((totalSeconds % 3600) / 60);
  const seconds = totalSeconds % 60;

  $("#day").text("0");
  $("#hour").text(String(hours).padStart(2, "0"));
  $("#minute").text(String(minutes).padStart(2, "0"));
  $("#second").text(String(seconds).padStart(2, "0"));
}

// نسخة الموبايل
function startCountdownMobile() {
  const now = new Date();
  const endOfDay = new Date();
  endOfDay.setHours(23, 59, 59, 999);

  const diff = endOfDay - now;
  if (diff <= 0) {
    $("#day-mobile, #hour-mobile, #minute-mobile, #second-mobile").text("0");
    return;
  }

  const totalSeconds = Math.floor(diff / 1000);
  const hours = Math.floor((totalSeconds % 86400) / 3600);
  const minutes = Math.floor((totalSeconds % 3600) / 60);
  const seconds = totalSeconds % 60;

  $("#day-mobile").text("0");
  $("#hour-mobile").text(String(hours).padStart(2, "0"));
  $("#minute-mobile").text(String(minutes).padStart(2, "0"));
  $("#second-mobile").text(String(seconds).padStart(2, "0"));
}

$(function () {
  startCountdown();
  startCountdownMobile();
  setInterval(startCountdown, 1000);
  setInterval(startCountdownMobile, 1000);
});
