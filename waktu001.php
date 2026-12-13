<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Paparan Waktu</title>
<link href="https://fonts.googleapis.com/css?family=PT+Sans" rel="stylesheet" type="text/css">
<link rel="stylesheet" media="screen" href="css/utama.css"/>
</head>
<body>
<div class="container">
	<div id="myclock"></div>
</div><!-- / class="container" -->

<script language="javascript" type="text/javascript" src="https://code.jquery.com/jquery-latest.min.js"></script>
<!-- src="js/jquery.thooClock.js
nak semak waktu 24 jam dengan 12 jam
13 - 1 / 14 - 2 / 15 - 3 / 16 - 4
17 - 5 / 18 - 6 / 19 - 7 / 20 - 8
21 - 9 / 22 - 10 / 23 - 11
-->
<script language="javascript" type="text/javascript" src="js/jquery.masaAmin.js"></script>
<script language="javascript">

var intVal, myclock;
$(window).resize(function(){
	window.location.reload()
});
$(document).ready(function(){
	var audioElement = new Audio("");
	//---------------------------------------------------------------------------------------------
	var fixedTime = null;// Tetapan waktu
	// Pilihan:
	// null     = Waktu semasa komputer
	// '17:50'  = Waktu yang ditetapkan sendiri (format 24 jam: hh:mm)

	if (fixedTime === null) {
		var now = new Date();
		fixedTime = now.toTimeString().substring(0, 5);
	}
	//---------------------------------------------------------------------------------------------
		//clock plugin constructor
		$('#myclock').thooClock({
			size:$(document).height()/1.4,
			onAlarm:function(){
				//all that happens onAlarm
				$('#alarm1').show();
				alarmBackground(0);
				//audio element just for alarm sound
				document.body.appendChild(audioElement);
				var canPlayType = audioElement.canPlayType("audio/ogg");
				if(canPlayType.match(/maybe|probably/i)) {
					audioElement.src = 'alarm.ogg';
				} else {
					audioElement.src = 'alarm.mp3';
				}
				// erst abspielen wenn genug vom mp3 geladen wurde
				audioElement.addEventListener('canplay', function() {
					audioElement.loop = true;
					audioElement.play();
				}, false);
			},
			showNumerals:true,
			fixedTime: fixedTime,
			/*brandText:'THOOYORK',brandText2:'Germany',*/
			brandText:'Amin Ledang',brandText2:'Malaysia',
			onEverySecond:function(){
				//callback that should be fired every second
			},
			//alarmTime:'15:10',
			offAlarm:function(){
				$('#alarm1').hide();
				audioElement.pause();
				clearTimeout(intVal);
				$('body').css('background-color','#FCFCFC');
			}
		});

	});

	$('#turnOffAlarm').click(function(){
		$.fn.thooClock.clearAlarm();
	});

	$('#set').click(function(){
		var inp = $('#altime').val();
		$.fn.thooClock.setAlarm(inp);
	});

	function alarmBackground(y){
			var color;
			if(y===1){
				color = '#CC0000';
				y=0;
			}
			else{
				color = '#FCFCFC';
				y+=1;
			}
			$('body').css('background-color',color);
			intVal = setTimeout(function(){alarmBackground(y);},100);
	}

</script>
</body>
</html>