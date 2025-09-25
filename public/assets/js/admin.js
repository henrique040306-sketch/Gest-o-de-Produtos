// admin helper
async function loadStats(){
  const res = await fetch('/public/ajax.php?action=count_stats');
  const j = await res.json();
  console.log('stats', j);
}
window.onload = loadStats;
