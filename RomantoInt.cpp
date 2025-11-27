#include<iostream>
#include<unordered_map>

using namespace std;
 int romanToInt(string s){
	unordered_map<char, int> value  = {
     	{'I', 1},
        {'V', 5},
        {'X', 10},
        {'L', 50},
        {'C', 100},
        {'D', 500},
        {'M', 1000}
	};
 	
 
 	
 	int res =0;
 	int prev =0;
 	for(int i = s.size()-1; i>=0;i--){
 		int curr = value[s[i]];
 		if( curr < prev){
 			res -=curr;
 			
		 }else{
		 	res += curr;
		 	
		 	prev = curr;

		 }
 		
	 }
	 return res;

 	
 }
 int main(){
 	string s;
 	cout<< "nhap chuoi la ma: " ;
 	cin>>s;
 	cout<< romanToInt(s);
 }
