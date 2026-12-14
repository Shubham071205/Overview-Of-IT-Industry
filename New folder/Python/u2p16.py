dict1={}
n=int(input("enter no. of players :"))
for i in range(n) :
    k=input("enter player's name :")
    v=input("enter score :")
    dict1.update({k:v})
print(dict1)
    
print("player in the match :")
for pname in dict1.keys():
    print(pname)
    
name=input("enter player name to get his score :")
runs=dict1.get(name,-1)
if runs == -1 :
    print("player not found")
else :
    print("{0} made {1} runs".format(name,runs))