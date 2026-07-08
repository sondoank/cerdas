const fs = require('fs');
const axios = require('axios');

exports.downloadImage = async(url, image_path)=>{
  axios({
    url,
    responseType: 'stream',
  }).then(
    response =>
      new Promise((resolve, reject) => {
        response.data
          .pipe(fs.createWriteStream(image_path))
          .on('finish', () => resolve())
          .on('error', e => reject(e));
      }),
  );
}

exports.IsGroup = function(number){
  if(number){
    if(number.endsWith('@g.us')){
      return true;
    }else{
      return false;
    }
  }else{
    return number;
  }
}

exports.ToWa = function(number) {
    if(number){
      if (number.endsWith('@g.us') || number=='status@broadcast') {
        return number;
      }else{
    // 1. Menghilangkan karakter selain angka
        let formatted = number.replace(/\D/g, '');  
        if (formatted.startsWith('0')) {
          formatted = '62' + formatted.substr(1);
        }
        // if(formatted.length == 11 && formatted.startsWith('62')){
        //     formatted = '0' + formatted.substr(2);
        // }
        if (!formatted.endsWith('@c.us')) {
          formatted += '@c.us';
        }
        return formatted; 
      }      
    }else{
      formatted = number;
      return formatted;
    }
  }
  
  exports.ToPhone = function(number) {
    if(number){
      if (number.endsWith('@g.us')) {
        return number;
      }else{        
        let pos = number.indexOf(":");
        if(pos>0){
          let formatted = number.substring(0, pos);
          return formatted;
        }else{
          let formatted = number.replace(/\D/g, '');  
          return formatted;
        }        
      }      
    }else{
      return number;
    }
    
  }
  
  exports.decodeEntities= (encodedString)=>{
    var translate_re = /&(nbsp|amp|quot|lt|gt);/g;
    var translate = {
        "nbsp":" ",
        "amp" : "&",
        "quot": "\"",
        "lt"  : "<",
        "gt"  : ">"
    };
    if(encodedString){
        return encodedString.replace(translate_re, function(match, entity) {
          return translate[entity];
      }).replace(/&#(\d+);/gi, function(match, numStr) {
          var num = parseInt(numStr, 10);
          return String.fromCharCode(num);
      });
    }else{
      return encodedString;
    }
    
  }
  
  
exports.TimeReplace=(waktu)=>{
  let Jam = new Date().getHours();
  let Hasil = "";
  if (Jam>=0 && Jam<10){
      Hasil = "Pagi";
  }else if (Jam >=10 && Jam<15){
      Hasil = "Siang";
  }else if (Jam >=15 && Jam<=17){
      Hasil = "Sore";
  }else{
      Hasil = "Malam";
  }  
  if(waktu){
    return waktu.replace(/Malam|Sore|Siang|Pagi/g, Hasil);
  }else{
    return waktu;
  }
  
}
  


